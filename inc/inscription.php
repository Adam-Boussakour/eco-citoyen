<?php
/**
 * Inscription et accès à l’espace membre.
 *
 * « Connecté » signifie connecté avec un compte du site éco-citoyen (compte créé par
 * l'inscription, dans la table indépendante Éco-citoyen). Une session d'administration WordPress (admin, éditeur…)
 * ne compte pas : l'équipe voit le site comme un visiteur non connecté.
 *
 * - Les pages du parcours et du compte sont réservées aux membres.
 *   Les visiteurs sont redirigés vers l’inscription, avec leur destination.
 * - Le formulaire d'inscription est affiché par le shortcode [eco_inscription]
 *   et traité côté serveur avant l'affichage de la page.
 * - Une personne déjà connectée rejoint la destination validée (questionnaire par défaut).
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
	return function_exists( 'eco_membre_current_id' ) && eco_membre_current_id() > 0;
}

function eco_url_page( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Pages réservées aux comptes Éco-citoyen, indépendantes du compte WordPress. */
function eco_pages_privees() {
	return array( 'coach', 'impact', 'bilan', 'conseils', 'defis', 'detail-du-defi', 'mes-defis-en-cours', 'historique-des-defis', 'progres', 'compte' );
}

/** Reconstruit une destination canonique et ne conserve que les paramètres utiles. */
function eco_destination_privee( $slug, $params = array() ) {
	if ( 'impact' === $slug ) { $slug = 'coach'; }
	$url = eco_url_page( $slug );
	$args = array();
	if ( 'detail-du-defi' === $slug && isset( $params['defi'] ) && is_string( $params['defi'] ) && in_array( $params['defi'], array( 'vegetal', 'portions', 'bouger', 'proteines' ), true ) ) {
		$args['defi'] = $params['defi'];
	}
	if ( 'compte' === $slug && ( $params['modifier'] ?? '' ) === '1' ) { $args['modifier'] = '1'; }
	if ( 'coach' === $slug && ( $params['bilan'] ?? '' ) === '1' ) { $args['bilan'] = '1'; }
	return $args ? add_query_arg( $args, $url ) : $url;
}

/** Adresse après inscription/connexion : pages internes autorisées, sans boucle possible. */
function eco_inscription_destination() {
	$par_defaut = eco_url_page( 'coach' );
	$raw = $_POST['redirect_to'] ?? $_GET['redirect_to'] ?? '';
	if ( ! is_string( $raw ) || '' === $raw ) { return $par_defaut; }
	$demande = wp_validate_redirect( esc_url_raw( wp_unslash( $raw ) ), $par_defaut );
	$parts = wp_parse_url( $demande );
	$home = wp_parse_url( home_url( '/' ) );
	if ( ! is_array( $parts ) || empty( $parts['path'] ) || isset( $parts['user'] ) || isset( $parts['pass'] ) ) { return $par_defaut; }
	if ( isset( $parts['host'] ) && ( strcasecmp( $parts['host'], $home['host'] ) !== 0 || ( $parts['port'] ?? null ) !== ( $home['port'] ?? null ) ) ) { return $par_defaut; }
	if ( isset( $parts['scheme'] ) && $parts['scheme'] !== $home['scheme'] ) { return $par_defaut; }
	$params = array();
	if ( isset( $parts['query'] ) ) { parse_str( $parts['query'], $params ); }
	foreach ( eco_pages_privees() as $slug ) {
		$chemin = wp_parse_url( eco_url_page( $slug ), PHP_URL_PATH );
		if ( untrailingslashit( $parts['path'] ) === untrailingslashit( $chemin ) ) { return eco_destination_privee( $slug, $params ); }
	}
	return $par_defaut;
}

/** Protection serveur avant le rendu et avant les traitements d'écriture. */
function eco_proteger_espace_membre() {
	if ( ! is_page( eco_pages_privees() ) ) { return; }
	nocache_headers();
	// Les réponses privées ne doivent pas être conservées dans un cache partagé.
	header( 'Cache-Control: no-store, private, max-age=0, must-revalidate' );
	$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
	$lecture = in_array( $method, array( 'GET', 'HEAD' ), true );
	$slug = '';
	foreach ( eco_pages_privees() as $page ) { if ( is_page( $page ) ) { $slug = $page; break; } }
	$destination = eco_destination_privee( $slug, wp_unslash( $_GET ) );
	$apercu = ( $_GET['apercu'] ?? '' ) === '1' && current_user_can( 'manage_options' ) && in_array( $slug, array( 'defis', 'detail-du-defi', 'mes-defis-en-cours', 'historique-des-defis', 'progres', 'compte' ), true );
	if ( $lecture && $apercu ) { return; }
	// Juste après une suppression de compte : la page Compte affiche seulement le message de confirmation.
	if ( $lecture && 'compte' === $slug && ( $_GET['suppression'] ?? '' ) === 'ok' && ! eco_est_connecte_au_site() ) { return; }
	if ( eco_est_connecte_au_site() ) {
		if ( $lecture && ( isset( $_GET['apercu'] ) || 'impact' === $slug ) ) { wp_safe_redirect( $destination ); exit; }
		return;
	}
	// Un enregistrement asynchrone sans session doit échouer explicitement.
	if ( ! $lecture && isset( $_POST['eco_defi_async'] ) ) {
		wp_send_json_error( array( 'message' => 'Session expirée. Connecte-toi à nouveau.' ), 403 );
	}
	$inscription = add_query_arg( 'redirect_to', rawurlencode( $destination ), eco_url_page( ECO_PAGE_INSCRIPTION ) );
	wp_safe_redirect( $inscription, $lecture ? 302 : 303 );
	exit;
}
add_action( 'template_redirect', 'eco_proteger_espace_membre', -1 );

/**
 * Redirections selon l'état de connexion, avant tout affichage.
 */
function eco_controle_acces() {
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
	}
	if ( ! function_exists( 'eco_membre_valid_password' ) || ! eco_membre_valid_password( $mot_de_passe ) ) {
		$erreurs['mot_de_passe'] = 'Ton mot de passe doit contenir au moins 12 caractères, dont un chiffre.';
	}
	if ( ! $valeurs['conditions'] ) {
		$erreurs['conditions'] = 'Coche la case pour confirmer que tu as lu la page Données personnelles.';
	}

	if ( ! $erreurs ) {
		$resultat = function_exists( 'eco_membre_register' ) ? eco_membre_register( $valeurs, $mot_de_passe ) : new WP_Error( 'indisponible', 'Inscription momentanément indisponible.' );
		if ( is_wp_error( $resultat ) ) {
			$erreurs['formulaire'] = $resultat->get_error_message();
		} else {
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
			required<?php echo $erreur ? ' aria-invalid="true"' : ''; ?><?php echo ( 'mot_de_passe' === $nom && 'inscription' === $contexte ) ? ' minlength="12" maxlength="256"' : ''; ?>>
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
		echo eco_champ_inscription( 'mot_de_passe', 'Mot de passe', 'password', '', '12 caractères minimum, dont un chiffre.', 'new-password' );
		?>

		<p class="eco-case<?php echo isset( $erreurs['conditions'] ) ? ' eco-champ--erreur' : ''; ?>">
			<input id="eco-inscription-conditions" name="conditions" type="checkbox" value="1" required<?php checked( $conditions ); ?>
				<?php echo isset( $erreurs['conditions'] ) ? ' aria-invalid="true" aria-describedby="eco-inscription-conditions-erreur"' : ''; ?>>
			<label for="eco-inscription-conditions">J’ai lu la page <a href="<?php echo esc_url( eco_url_page( 'donnees-personnelles' ) ); ?>">Données personnelles</a>.</label>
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


