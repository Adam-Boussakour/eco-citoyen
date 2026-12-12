<?php
/**
 * Connexion à un compte du site éco-citoyen.
 *
 * - Le formulaire est affiché par le shortcode [eco_connexion] sur la page « Connexion »
 *   (slug `connexion`) et traité côté serveur avant l'affichage de la page.
 * - Une personne déjà connectée au site qui ouvre la connexion part directement à sa destination
 *   (le questionnaire par défaut).
 * - Les fonctions communes (destination, champ de formulaire, état « connecté ») sont dans
 *   inc/inscription.php, chargé avant ce fichier.
 */

defined( 'ABSPATH' ) || exit;

const ECO_PAGE_CONNEXION = 'connexion';

/**
 * Erreurs et valeurs saisies, partagées entre le traitement et l'affichage du formulaire.
 */
$GLOBALS['eco_connexion'] = array(
	'erreurs' => array(),
	'valeurs' => array(),
);

/**
 * Redirection et traitement du formulaire, avant tout affichage.
 */
function eco_controle_connexion() {
	if ( ! is_page( ECO_PAGE_CONNEXION ) ) {
		return;
	}

	if ( eco_est_connecte_au_site() ) {
		wp_safe_redirect( eco_inscription_destination() );
		exit;
	}

	if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['eco_connexion_nonce'] ) ) {
		eco_traiter_connexion();
	}
}
add_action( 'template_redirect', 'eco_controle_connexion' );

/**
 * Vérifie les champs puis connecte la personne avec wp_signon.
 * En cas d'erreur, la page s'affiche de nouveau avec les messages et l'adresse e-mail saisie.
 */
function eco_traiter_connexion() {
	$erreurs = array();

	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['eco_connexion_nonce'] ) ), 'eco_connexion' ) ) {
		$erreurs['formulaire'] = 'La session a expiré. Recharge la page puis réessaie.';
	}

	$valeurs = array(
		'email'           => trim( sanitize_text_field( wp_unslash( $_POST['email'] ?? '' ) ) ),
		'rester_connecte' => ! empty( $_POST['rester_connecte'] ),
	);
	// Le mot de passe n'est ni nettoyé ni réaffiché : il est transmis tel quel à WordPress.
	$mot_de_passe = (string) wp_unslash( $_POST['mot_de_passe'] ?? '' );

	if ( ! is_email( $valeurs['email'] ) ) {
		$erreurs['email'] = 'Indique une adresse e-mail valide, par exemple nom@exemple.be.';
	}
	if ( '' === $mot_de_passe ) {
		$erreurs['mot_de_passe'] = 'Indique ton mot de passe.';
	}

	if ( ! $erreurs ) {
		$utilisateur = wp_signon(
			array(
				'user_login'    => $valeurs['email'],
				'user_password' => $mot_de_passe,
				'remember'      => $valeurs['rester_connecte'],
			),
			is_ssl()
		);

		if ( is_wp_error( $utilisateur ) ) {
			// Même message que l'adresse soit inconnue ou le mot de passe faux : on ne révèle pas
			// si un compte existe pour cette adresse.
			$erreurs['formulaire'] = 'L’adresse e-mail ou le mot de passe est incorrect.';
		} else {
			// Un compte d'équipe (admin, éditeur…) part vers l'administration, pas vers le questionnaire.
			$destination = user_can( $utilisateur, 'edit_posts' ) ? admin_url() : eco_inscription_destination();
			wp_safe_redirect( $destination );
			exit;
		}
	}

	$GLOBALS['eco_connexion'] = array(
		'erreurs' => $erreurs,
		'valeurs' => $valeurs,
	);
}

/**
 * Shortcode [eco_connexion] : formulaire de connexion.
 */
function eco_render_connexion() {
	$erreurs         = $GLOBALS['eco_connexion']['erreurs'];
	$rester_connecte = ! empty( $GLOBALS['eco_connexion']['valeurs']['rester_connecte'] );
	$destination     = eco_inscription_destination();
	$inscription     = add_query_arg( 'redirect_to', rawurlencode( $destination ), eco_url_page( ECO_PAGE_INSCRIPTION ) );

	ob_start();
	?>
	<form class="eco-compte-formulaire" method="post" action="<?php echo esc_url( eco_url_page( ECO_PAGE_CONNEXION ) ); ?>" novalidate>
		<?php if ( $erreurs ) : ?>
			<div class="eco-form-resume" role="alert" tabindex="-1" autofocus>
				<p><strong>Tu n’es pas encore connecté·e.</strong></p>
				<p><?php echo esc_html( $erreurs['formulaire'] ?? 'Corrige les champs indiqués ci-dessous.' ); ?></p>
			</div>
		<?php endif; ?>

		<?php
		echo eco_champ_inscription( 'email', 'Adresse e-mail', 'email', 'nom@exemple.be', 'Celle utilisée pour créer ton compte.', 'email', 'connexion' );
		echo eco_champ_inscription( 'mot_de_passe', 'Mot de passe', 'password', '', 'Entre ton mot de passe.', 'current-password', 'connexion' );
		?>

		<div class="eco-connexion-options">
			<p class="eco-case">
				<input id="eco-connexion-rester-connecte" name="rester_connecte" type="checkbox" value="1"<?php checked( $rester_connecte ); ?>>
				<label for="eco-connexion-rester-connecte">Rester connecté·e</label>
			</p>
			<a class="eco-connexion-oubli" href="<?php echo esc_url( wp_lostpassword_url( eco_url_page( ECO_PAGE_CONNEXION ) ) ); ?>">Mot de passe oublié ?</a>
		</div>

		<input type="hidden" name="redirect_to" value="<?php echo esc_url( $destination ); ?>">
		<?php wp_nonce_field( 'eco_connexion', 'eco_connexion_nonce' ); ?>

		<div class="eco-compte-actions">
			<button class="wp-element-button" type="submit">Me connecter</button>
			<p class="eco-connexion-separateur">Pas encore de compte ?</p>
			<a class="wp-element-button eco-bouton-contour" href="<?php echo esc_url( $inscription ); ?>">Créer mon compte</a>
		</div>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'eco_connexion', 'eco_render_connexion' );
