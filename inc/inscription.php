<?php
/**
 * Inscription et accès au questionnaire.
 *
 * « Connecté » signifie connecté avec un compte du site éco-citoyen (compte créé par
 * l'inscription, rôle Abonné). Une session d'administration WordPress (admin, éditeur…)
 * ne compte pas : l'équipe voit le site comme un visiteur non connecté.
 *
 * - La page « Mon impact » (slug `impact`) est réservée aux personnes connectées au site :
 *   sinon, on est redirigé vers la page « Inscription » (slug `inscription`).
 * - Le formulaire d'inscription est affiché par le shortcode [eco_inscription]
 *   et traité côté serveur avant l'affichage de la page.
 * - Une personne déjà connectée qui ouvre l'inscription part directement au questionnaire.
 */

defined( 'ABSPATH' ) || exit;

const ECO_PAGE_INSCRIPTION   = 'inscription';
const ECO_PAGE_QUESTIONNAIRE = 'impact';

/**
 * Erreurs et valeurs saisies, partagées entre le traitement et l'affichage du formulaire.
 */
$GLOBALS['eco_inscription'] = array(
	'erreurs' => array(),
	'valeurs' => array(),
);

/**
 * Vrai si la personne est connectée avec un compte du site (et non un compte d'équipe
 * qui peut modifier le contenu dans WordPress).
 */
function eco_est_connecte_au_site() {
	return is_user_logged_in() && ! current_user_can( 'edit_posts' );
}

function eco_url_page( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Adresse où renvoyer la personne après l'inscription : uniquement une adresse du site,
 * sinon le questionnaire.
 */
function eco_inscription_destination() {
	$par_defaut = eco_url_page( ECO_PAGE_QUESTIONNAIRE );
	$demande    = isset( $_REQUEST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_REQUEST['redirect_to'] ) ) : '';

	return $demande ? wp_validate_redirect( $demande, $par_defaut ) : $par_defaut;
}

/**
 * Redirections selon l'état de connexion, avant tout affichage.
 */
function eco_controle_acces() {
	if ( is_page( ECO_PAGE_QUESTIONNAIRE ) && ! eco_est_connecte_au_site() ) {
		$inscription = add_query_arg( 'redirect_to', rawurlencode( eco_url_page( ECO_PAGE_QUESTIONNAIRE ) ), eco_url_page( ECO_PAGE_INSCRIPTION ) );
		wp_safe_redirect( $inscription );
		exit;
	}

	if ( ! is_page( ECO_PAGE_INSCRIPTION ) ) {
		return;
	}

	if ( eco_est_connecte_au_site() ) {
		wp_safe_redirect( eco_inscription_destination() );
		exit;
	}

	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['eco_inscription_nonce'] ) ) {
		eco_traiter_inscription();
	}
}
add_action( 'template_redirect', 'eco_controle_acces' );

/**
 * Vérifie les champs, crée le compte, connecte la personne puis la redirige.
 * En cas d'erreur, la page s'affiche de nouveau avec les messages et les valeurs saisies.
 */
function eco_traiter_inscription() {
	$erreurs = array();

	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['eco_inscription_nonce'] ) ), 'eco_inscription' ) ) {
		$erreurs['formulaire'] = 'La session a expiré. Recharge la page puis réessaie.';
	}

	$valeurs = array(
		'prenom'     => sanitize_text_field( wp_unslash( $_POST['prenom'] ?? '' ) ),
		'nom'        => sanitize_text_field( wp_unslash( $_POST['nom'] ?? '' ) ),
		'email'      => trim( sanitize_text_field( wp_unslash( $_POST['email'] ?? '' ) ) ),
		'conditions' => ! empty( $_POST['conditions'] ),
	);
	// Le mot de passe n'est ni nettoyé ni réaffiché : il est utilisé tel quel puis haché par WordPress.
	$mot_de_passe = (string) wp_unslash( $_POST['mot_de_passe'] ?? '' );

	if ( '' === $valeurs['prenom'] ) {
		$erreurs['prenom'] = 'Indique ton prénom.';
	}
	if ( '' === $valeurs['nom'] ) {
		$erreurs['nom'] = 'Indique ton nom.';
	}
	if ( ! is_email( $valeurs['email'] ) || sanitize_email( $valeurs['email'] ) !== $valeurs['email'] ) {
		$erreurs['email'] = 'Indique une adresse e-mail valide, par exemple nom@exemple.be.';
	} elseif ( email_exists( $valeurs['email'] ) || username_exists( $valeurs['email'] ) ) {
		$erreurs['email'] = 'Un compte existe déjà avec cette adresse. Connecte-toi plutôt.';
	}
	if ( mb_strlen( $mot_de_passe ) < 8 || ! preg_match( '/\d/', $mot_de_passe ) ) {
		$erreurs['mot_de_passe'] = 'Ton mot de passe doit contenir au moins 8 caractères, dont un chiffre.';
	}
	if ( ! $valeurs['conditions'] ) {
		$erreurs['conditions'] = 'Accepte les conditions d’utilisation pour créer ton compte.';
	}

	if ( ! $erreurs ) {
		$utilisateur = wp_insert_user(
			array(
				'user_login'   => $valeurs['email'],
				'user_email'   => $valeurs['email'],
				'user_pass'    => $mot_de_passe,
				'first_name'   => $valeurs['prenom'],
				'last_name'    => $valeurs['nom'],
				'display_name' => $valeurs['prenom'],
				'role'         => get_option( 'default_role', 'subscriber' ),
			)
		);

		if ( is_wp_error( $utilisateur ) ) {
			$erreurs['formulaire'] = 'Ton compte n’a pas pu être créé. Réessaie dans quelques instants.';
		} else {
			wp_set_current_user( $utilisateur );
			wp_set_auth_cookie( $utilisateur, false, is_ssl() );
			wp_safe_redirect( eco_inscription_destination() );
			exit;
		}
	}

	$GLOBALS['eco_inscription'] = array(
		'erreurs' => $erreurs,
		'valeurs' => $valeurs,
	);
}

/**
 * Un champ texte du formulaire, avec son libellé, son aide et son éventuelle erreur.
 * $contexte : « inscription » ou « connexion » (formulaire dont viennent les erreurs et valeurs).
 */
function eco_champ_inscription( $nom, $libelle, $type, $exemple, $aide, $autocomplete, $contexte = 'inscription' ) {
	$donnees = $GLOBALS[ 'eco_' . $contexte ] ?? array();
	$erreur  = $donnees['erreurs'][ $nom ] ?? '';
	$valeur  = 'mot_de_passe' === $nom ? '' : ( $donnees['valeurs'][ $nom ] ?? '' );
	$id      = 'eco-' . $contexte . '-' . str_replace( '_', '-', $nom );
	$decrit = $id . '-aide' . ( $erreur ? ' ' . $id . '-erreur' : '' );

	ob_start();
	?>
	<p class="eco-champ<?php echo $erreur ? ' eco-champ--erreur' : ''; ?>">
		<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $libelle ); ?></label>
		<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $nom ); ?>" type="<?php echo esc_attr( $type ); ?>"
			value="<?php echo esc_attr( $valeur ); ?>" placeholder="<?php echo esc_attr( $exemple ); ?>"
			autocomplete="<?php echo esc_attr( $autocomplete ); ?>" aria-describedby="<?php echo esc_attr( $decrit ); ?>"
			required<?php echo $erreur ? ' aria-invalid="true"' : ''; ?><?php echo ( 'mot_de_passe' === $nom && 'inscription' === $contexte ) ? ' minlength="8"' : ''; ?>>
		<span id="<?php echo esc_attr( $id ); ?>-aide" class="eco-form-mention"><?php echo esc_html( $aide ); ?></span>
		<?php if ( $erreur ) : ?>
			<span id="<?php echo esc_attr( $id ); ?>-erreur" class="eco-form-erreur"><?php echo esc_html( $erreur ); ?></span>
		<?php endif; ?>
	</p>
	<?php
	return ob_get_clean();
}

/**
 * Shortcode [eco_inscription] : formulaire de création de compte.
 */
function eco_render_inscription() {
	$erreurs     = $GLOBALS['eco_inscription']['erreurs'];
	$conditions  = ! empty( $GLOBALS['eco_inscription']['valeurs']['conditions'] );
	$destination = eco_inscription_destination();
	$connexion   = add_query_arg( 'redirect_to', rawurlencode( $destination ), eco_url_page( ECO_PAGE_CONNEXION ) );

	ob_start();
	?>
	<form class="eco-compte-formulaire" method="post" action="<?php echo esc_url( eco_url_page( ECO_PAGE_INSCRIPTION ) ); ?>" novalidate>
		<?php if ( $erreurs ) : ?>
			<div class="eco-form-resume" role="alert" tabindex="-1" autofocus>
				<p><strong>Ton compte n’a pas encore été créé.</strong></p>
				<p><?php echo esc_html( $erreurs['formulaire'] ?? 'Corrige les champs indiqués ci-dessous.' ); ?></p>
			</div>
		<?php endif; ?>

		<?php
		echo eco_champ_inscription( 'prenom', 'Prénom', 'text', 'Ex. Lina', 'Il s’affichera sur ton espace.', 'given-name' );
		echo eco_champ_inscription( 'nom', 'Nom', 'text', 'Ex. Dupont', 'Visible uniquement sur ton compte.', 'family-name' );
		echo eco_champ_inscription( 'email', 'Adresse e-mail', 'email', 'nom@exemple.be', 'Utilisée pour te connecter.', 'email' );
		echo eco_champ_inscription( 'mot_de_passe', 'Mot de passe', 'password', '', '8 caractères minimum, dont un chiffre.', 'new-password' );
		?>

		<p class="eco-case<?php echo isset( $erreurs['conditions'] ) ? ' eco-champ--erreur' : ''; ?>">
			<input id="eco-inscription-conditions" name="conditions" type="checkbox" value="1" required<?php checked( $conditions ); ?>
				<?php echo isset( $erreurs['conditions'] ) ? ' aria-invalid="true" aria-describedby="eco-inscription-conditions-erreur"' : ''; ?>>
			<label for="eco-inscription-conditions">J’accepte les conditions d’utilisation et la politique de confidentialité.</label>
			<?php if ( isset( $erreurs['conditions'] ) ) : ?>
				<span id="eco-inscription-conditions-erreur" class="eco-form-erreur"><?php echo esc_html( $erreurs['conditions'] ); ?></span>
			<?php endif; ?>
		</p>

		<input type="hidden" name="redirect_to" value="<?php echo esc_url( $destination ); ?>">
		<?php wp_nonce_field( 'eco_inscription', 'eco_inscription_nonce' ); ?>

		<div class="eco-compte-actions">
			<button class="wp-element-button" type="submit">Créer mon compte</button>
			<a class="wp-element-button eco-bouton-contour" href="<?php echo esc_url( $connexion ); ?>">J’ai déjà un compte</a>
		</div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'eco_inscription', 'eco_render_inscription' );
