<?php
/**
 * Comptes Éco-citoyen avec les utilisateurs WordPress.
 *
 * Chaque inscription crée un utilisateur WordPress au rôle « Abonné » : il apparaît dans
 * Utilisateurs › Tous les utilisateurs. La connexion utilise la session WordPress
 * (cookies wordpress_logged_in_…). Le bilan et la progression des défis sont gardés dans
 * les métadonnées de l'utilisateur (eco_bilan, eco_progression).
 *
 * Les fonctions gardent les noms de l'ancienne extension « Éco-citoyen — Comptes » pour que
 * le reste du thème n'ait pas à changer. Les abonnés restent les membres ordinaires.
 * Une session WordPress administrateur peut également utiliser le parcours, sans changer de rôle.
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Qui est membre ? ---------- */

function eco_membre_est_membre( $user ) {
	return $user instanceof WP_User && $user->exists()
		&& in_array( 'subscriber', (array) $user->roles, true )
		&& ! user_can( $user, 'edit_posts' );
}

/** Le membre connecté, sous la forme attendue par le thème (id, email, prenom, nom, created_at), ou null. */
function eco_membre_current() {
	$user = wp_get_current_user();
	if ( ! eco_membre_est_membre( $user ) && ! user_can( $user, 'manage_options' ) ) {
		return null;
	}
	return (object) array(
		'id'         => (int) $user->ID,
		'email'      => $user->user_email,
		'prenom'     => $user->first_name ? $user->first_name : $user->display_name,
		'nom'        => $user->last_name,
		'created_at' => $user->user_registered,
	);
}

function eco_membre_current_id() {
	$member = eco_membre_current();
	return $member ? $member->id : 0;
}

function eco_membre_acces_coach() {
	return eco_membre_current_id() > 0 || current_user_can( 'edit_posts' );
}

/* ---------- Outils communs ---------- */

function eco_membre_post( $key ) {
	$v = $_POST[ $key ] ?? '';
	return is_string( $v ) ? wp_unslash( $v ) : '';
}

function eco_membre_email( $email ) {
	$email = strtolower( trim( $email ) );
	return strlen( $email ) <= 190 && is_email( $email ) ? $email : '';
}

function eco_membre_valid_password( $pass ) {
	return strlen( $pass ) <= 256 && mb_strlen( $pass ) >= 12 && preg_match( '/[0-9]/', $pass );
}

/** Limite les tentatives : 30 par adresse IP et 6 par adresse e-mail, sur 15 minutes. */
function eco_membre_limit( $action, $email ) {
	$ip   = (string) ( $_SERVER['REMOTE_ADDR'] ?? 'unknown' );
	$keys = array(
		array( 'eco_limit_' . hash_hmac( 'sha256', $action . '|ip|' . $ip, wp_salt( 'auth' ) ), 30 ),
		array( 'eco_limit_' . hash_hmac( 'sha256', $action . '|email|' . $email, wp_salt( 'auth' ) ), 6 ),
	);
	foreach ( $keys as $pair ) {
		if ( (int) get_transient( $pair[0] ) >= $pair[1] ) {
			return false;
		}
	}
	foreach ( $keys as $pair ) {
		set_transient( $pair[0], (int) get_transient( $pair[0] ) + 1, 15 * MINUTE_IN_SECONDS );
	}
	return true;
}

/** Identifiant WordPress lisible et unique, fabriqué à partir du prénom et du nom (ex. lina.dupont). */
function eco_membre_identifiant( $prenom, $nom ) {
	$base = sanitize_user( strtolower( remove_accents( $prenom . '.' . $nom ) ), true );
	$base = trim( preg_replace( '/[^a-z0-9._-]+/', '', str_replace( ' ', '-', $base ) ), '.-_' );
	if ( '' === $base ) {
		$base = 'membre';
	}
	$base  = substr( $base, 0, 50 );
	$login = $base;
	for ( $i = 2; username_exists( $login ); $i++ ) {
		$login = $base . $i;
	}
	return $login;
}

/* ---------- Inscription, connexion, déconnexion ---------- */

function eco_membre_register( $values, $password ) {
	$email = eco_membre_email( $values['email'] ?? '' );
	if ( ! $email || ! eco_membre_valid_password( $password ) || empty( $values['conditions'] ) ) {
		return new WP_Error( 'validation', 'Vérifie les informations du formulaire.' );
	}
	if ( ! eco_membre_limit( 'register', $email ) ) {
		return new WP_Error( 'rate', 'Trop de tentatives. Réessaie dans 15 minutes.' );
	}
	if ( email_exists( $email ) ) {
		return new WP_Error( 'exists', 'Un compte existe déjà avec cette adresse. Connecte-toi plutôt.' );
	}
	$prenom = sanitize_text_field( $values['prenom'] ?? '' );
	$nom    = sanitize_text_field( $values['nom'] ?? '' );
	if ( ! $prenom || ! $nom || mb_strlen( $prenom ) > 100 || mb_strlen( $nom ) > 100 ) {
		return new WP_Error( 'validation', 'Indique un prénom et un nom de 100 caractères maximum.' );
	}
	$id = wp_insert_user(
		array(
			'user_login'           => eco_membre_identifiant( $prenom, $nom ),
			'user_email'           => $email,
			'user_pass'            => $password, // haché par WordPress
			'first_name'           => $prenom,
			'last_name'            => $nom,
			'display_name'         => $prenom,
			'nickname'             => $prenom,
			'role'                 => 'subscriber',
			'show_admin_bar_front' => 'false',
		)
	);
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'save', 'Ton compte n’a pas pu être créé. Réessaie ou connecte-toi.' );
	}
	update_user_meta( $id, 'eco_consentement', gmdate( 'Y-m-d H:i:s' ) );
	wp_set_current_user( $id );
	wp_set_auth_cookie( $id, false, is_ssl() );
	return true;
}

function eco_membre_login( $email, $password, $remember = false ) {
	$email   = eco_membre_email( $email );
	$generic = new WP_Error( 'invalid', 'L’adresse e-mail ou le mot de passe est incorrect.' );
	if ( ! $email || ! $password || strlen( $password ) > 4096 ) {
		return $generic;
	}
	if ( ! eco_membre_limit( 'login', $email ) ) {
		return new WP_Error( 'rate', 'Trop de tentatives. Réessaie dans 15 minutes.' );
	}
	// wp_signon passe par les contrôles de WordPress et de Wordfence (protection contre les attaques).
	$user = wp_signon(
		array(
			'user_login'    => $email,
			'user_password' => $password,
			'remember'      => (bool) $remember,
		),
		is_ssl()
	);
	if ( is_wp_error( $user ) ) {
		return $generic;
	}
	if ( ! eco_membre_est_membre( $user ) ) {
		// Les comptes d'équipe se connectent par l'administration WordPress, pas par le site.
		wp_clear_auth_cookie();
		wp_set_current_user( 0 );
		return new WP_Error( 'equipe', 'Ce compte est un compte d’équipe : connecte-toi depuis l’administration WordPress.' );
	}
	wp_set_current_user( $user->ID );
	return true;
}

function eco_membre_logout() {
	wp_logout();
}

/** Durée de connexion des membres : 12 heures, ou 30 jours avec « Rester connecté·e ». */
add_filter(
	'auth_cookie_expiration',
	function ( $duree, $user_id, $remember ) {
		return eco_membre_est_membre( get_userdata( $user_id ) ) ? ( $remember ? 30 * DAY_IN_SECONDS : 12 * HOUR_IN_SECONDS ) : $duree;
	},
	10,
	3
);

/* ---------- Ce qu'un membre voit de WordPress ---------- */

// Pas de barre noire d'administration pour les membres.
add_filter(
	'show_admin_bar',
	function ( $show ) {
		return eco_membre_est_membre( wp_get_current_user() ) ? false : $show;
	}
);

// Pas d'accès au tableau de bord : un membre est renvoyé vers son compte (les appels AJAX restent permis).
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ! eco_membre_est_membre( wp_get_current_user() ) ) {
			return;
		}
		wp_safe_redirect( home_url( '/compte/' ) );
		exit;
	}
);

// Après une connexion par wp-login.php, un membre arrive sur son compte.
add_filter(
	'login_redirect',
	function ( $redirect, $requested, $user ) {
		return eco_membre_est_membre( $user ) ? home_url( '/compte/' ) : $redirect;
	},
	10,
	3
);

/* ---------- Pages du parcours : pas de cache, déconnexion ---------- */

add_action(
	'template_redirect',
	function () {
		if ( ! is_page( array( 'inscription', 'connexion', 'coach', 'impact', 'bilan', 'compte' ) ) ) {
			return;
		}
		nocache_headers();
		if ( is_page( 'connexion' ) && isset( $_GET['eco_reset'] ) ) {
			header( 'Referrer-Policy: no-referrer' );
		}
		if ( is_page( 'compte' ) && 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['eco_membre_logout'] ) ) {
			if ( ! eco_membre_current_id() || ! wp_verify_nonce( eco_membre_post( 'eco_membre_logout' ), 'eco_membre_logout' ) ) {
				wp_die( 'Session expirée.', '', array( 'response' => 403 ) );
			}
			eco_membre_logout();
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
	},
	0
);

/* ---------- Bilan et progression (métadonnées de l'utilisateur) ---------- */

function eco_membre_bilan() {
	$id = eco_membre_current_id();
	if ( ! $id ) {
		return null;
	}
	$record = get_user_meta( $id, 'eco_bilan', true );
	return is_array( $record ) && is_array( $record['reponses'] ?? null ) ? $record : null;
}

function eco_membre_save_bilan( $record ) {
	$id = eco_membre_current_id();
	if ( ! $id || ! is_array( $record ) ) {
		return false;
	}
	update_user_meta( $id, 'eco_bilan', wp_slash( $record ) );
	return get_user_meta( $id, 'eco_bilan', true ) == $record; // phpcs:ignore Universal.Operators.StrictComparisons
}

/** Progression des défis telle qu'elle est enregistrée (texte JSON), ou null si aucune. */
function eco_membre_progression_brute( $id ) {
	global $wpdb;
	return $wpdb->get_var( $wpdb->prepare( "SELECT meta_value FROM {$wpdb->usermeta} WHERE user_id=%d AND meta_key='eco_progression' LIMIT 1", $id ) );
}

/**
 * Remplace la progression seulement si elle n'a pas changé entre-temps (deux clics en même
 * temps ne donnent jamais deux fois les points). Renvoie 1 si c'est fait, 0 si elle a changé,
 * false en cas d'erreur.
 */
function eco_membre_progression_remplacer( $id, $ancienne, $nouvelle ) {
	global $wpdb;
	if ( null === $ancienne ) {
		$ok = add_user_meta( $id, 'eco_progression', wp_slash( $nouvelle ), true );
		return $ok ? 1 : 0;
	}
	$resultat = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->usermeta} SET meta_value=%s WHERE user_id=%d AND meta_key='eco_progression' AND BINARY meta_value=%s", $nouvelle, $id, $ancienne ) );
	wp_cache_delete( $id, 'user_meta' );
	return $resultat;
}

/* ---------- Mot de passe oublié (clés de WordPress, valables 30 minutes) ---------- */

add_filter(
	'password_reset_expiration',
	function () {
		return 30 * MINUTE_IN_SECONDS;
	}
);

function eco_membre_reset_url() {
	return add_query_arg( 'eco_reset', '1', home_url( '/connexion/' ) );
}

function eco_membre_reset_request( $email ) {
	$email = eco_membre_email( $email );
	if ( ! $email || ! eco_membre_limit( 'reset', $email ) ) {
		return;
	}
	$user = get_user_by( 'email', $email );
	if ( ! eco_membre_est_membre( $user ) ) {
		return;
	}
	$key = get_password_reset_key( $user );
	if ( is_wp_error( $key ) ) {
		return;
	}
	$url = add_query_arg(
		array(
			'key'   => $key,
			'login' => rawurlencode( $user->user_login ),
		),
		eco_membre_reset_url()
	);
	wp_mail( $user->user_email, 'Réinitialiser ton mot de passe Éco-citoyen', "Tu as demandé un nouveau mot de passe. Ce lien expire dans 30 minutes :\n\n" . $url . "\n\nSi tu n'es pas à l'origine de cette demande, ignore cet e-mail." );
}

function eco_membre_reset_password( $key, $login, $password ) {
	if ( ! eco_membre_valid_password( $password ) ) {
		return false;
	}
	$user = check_password_reset_key( $key, $login );
	if ( is_wp_error( $user ) || ! eco_membre_est_membre( $user ) ) {
		return false;
	}
	reset_password( $user, $password );
	WP_Session_Tokens::get_instance( $user->ID )->destroy_all();
	return true;
}

function eco_membre_reset_form() {
	static $rendered = null;
	if ( null !== $rendered ) {
		return $rendered;
	}
	$key   = is_string( $_GET['key'] ?? null ) && preg_match( '/^[A-Za-z0-9]{1,64}$/D', $_GET['key'] ) ? $_GET['key'] : '';
	$login = is_string( $_GET['login'] ?? null ) ? sanitize_user( wp_unslash( $_GET['login'] ) ) : '';
	$lien  = $key && $login;
	$message = '';
	if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['eco_membre_reset_nonce'] ) ) {
		if ( ! wp_verify_nonce( eco_membre_post( 'eco_membre_reset_nonce' ), 'eco_membre_reset' ) ) {
			$message = 'Session expirée. Recharge la page.';
		} elseif ( $lien ) {
			$message = eco_membre_reset_password( $key, $login, eco_membre_post( 'mot_de_passe' ) ) ? 'Mot de passe modifié. Tu peux te connecter.' : 'Lien invalide ou expiré, ou mot de passe insuffisant. Demande un nouveau lien si nécessaire.';
		} else {
			eco_membre_reset_request( eco_membre_post( 'email' ) );
			$message = 'Si cette adresse correspond à un compte Éco-citoyen, un lien de récupération te sera envoyé.';
		}
	}
	$action = $lien ? add_query_arg( array( 'key' => $key, 'login' => rawurlencode( $login ) ), eco_membre_reset_url() ) : eco_membre_reset_url();
	ob_start(); ?>
	<form class="eco-compte-formulaire" action="<?php echo esc_url( $action ); ?>" method="post">
	  <h2><?php echo $lien ? 'Choisir un nouveau mot de passe' : 'Mot de passe oublié ?'; ?></h2>
	  <?php if ( $message ) : ?><p role="status"><?php echo esc_html( $message ); ?></p><?php endif; ?>
	  <?php if ( $lien ) : ?>
		<p class="eco-champ"><label for="eco-reset-mdp">Nouveau mot de passe</label><input id="eco-reset-mdp" name="mot_de_passe" type="password" minlength="12" maxlength="256" autocomplete="new-password" required><small>12 caractères minimum, dont un chiffre.</small></p>
	  <?php else : ?>
		<p class="eco-champ"><label for="eco-reset-email">Adresse e-mail</label><input id="eco-reset-email" name="email" type="email" autocomplete="email" required></p>
	  <?php endif; ?>
	  <?php wp_nonce_field( 'eco_membre_reset', 'eco_membre_reset_nonce' ); ?>
	  <button type="submit" class="wp-element-button"><?php echo $lien ? 'Modifier le mot de passe' : 'Envoyer le lien'; ?></button>
	  <p><a href="<?php echo esc_url( home_url( '/connexion/' ) ); ?>">Revenir à la connexion</a></p>
	</form>
	<?php
	return $rendered = ob_get_clean();
}

/* ---------- Page Compte de secours (si la page est vide) ---------- */

add_shortcode(
	'eco_membre_compte',
	function () {
		$member = eco_membre_current();
		ob_start();
		?>
	<section class="eco-surface has-surface-background-color has-background" style="padding:clamp(20px,4vw,36px);max-width:1000px;margin:2rem auto;border-radius:20px">
		<?php if ( ! $member ) : ?>
		<h2>Mon espace Éco-citoyen</h2><p>Connecte-toi pour retrouver ton bilan et suivre tes progrès.</p>
		<a class="wp-element-button" href="<?php echo esc_url( add_query_arg( 'redirect_to', home_url( '/compte/' ), home_url( '/connexion/' ) ) ); ?>">Me connecter</a>
		<p><a href="<?php echo esc_url( home_url( '/inscription/' ) ); ?>">Créer mon compte</a></p>
			<?php
		else :
			$bilan  = eco_membre_bilan();
			$points = function_exists( 'eco_defis_points_membre' ) ? eco_defis_points_membre( $member->id ) : 0;
			?>
		<h2>Bonjour <?php echo esc_html( $member->prenom ); ?> !</h2>
		<p><?php echo esc_html( $member->email ); ?></p>
			<?php if ( $bilan && isset( $bilan['score'] ) ) : ?>
			<p><strong>Ton score actuel : <?php echo esc_html( min( 100, max( 0, (int) $bilan['score'] ) + $points ) ); ?>/100</strong></p>
				<?php if ( $points > 0 ) : ?><p>Score du questionnaire : <?php echo esc_html( (int) $bilan['score'] ); ?>/100 · +<?php echo esc_html( $points ); ?> points de défis.</p><?php endif; ?>
			<?php else : ?>
			<p>Tu n’as pas encore enregistré de bilan.</p>
				<?php if ( $points > 0 ) : ?><p>Points gagnés grâce aux défis : <?php echo esc_html( $points ); ?></p><?php endif; ?>
			<?php endif; ?>
		<p><a class="wp-element-button" href="<?php echo esc_url( home_url( '/coach/' ) ); ?>">Découvrir mon impact</a></p>
		<form action="<?php echo esc_url( home_url( '/compte/' ) ); ?>" method="post">
			<?php wp_nonce_field( 'eco_membre_logout', 'eco_membre_logout' ); ?>
		  <button type="submit" class="wp-element-button eco-bouton-contour">Me déconnecter</button>
		</form>
		<?php endif; ?>
	</section>
		<?php
		return ob_get_clean();
	}
);

add_filter(
	'the_content',
	function ( $content ) {
		if ( is_page( 'compte' ) && ! is_admin() && '' === trim( wp_strip_all_tags( $content ) ) ) {
			return do_shortcode( '[eco_membre_compte]' );
		}
		return $content;
	},
	20
);

/* Les comptes administrateurs restent gérés exclusivement par WordPress. */
add_action( 'template_redirect', function () {
	if ( ! is_page( 'compte' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['eco_membre_suppression'] ) ) {
		wp_die( 'Un compte administrateur ne peut pas être supprimé depuis le site.', '', array( 'response' => 403 ) );
	}
	if ( isset( $_GET['modifier'] ) || isset( $_GET['supprimer'] ) || isset( $_POST['eco_membre_profil'] ) ) {
		wp_safe_redirect( admin_url( 'profile.php' ) );
		exit;
	}
}, 0 );

/* ---------- Modifier son profil ---------- */

function eco_membre_profil_nonce_action() {
	return 'eco_membre_profil';
}

function eco_membre_modifier_profil() {
	if ( ! is_page( 'compte' ) || ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' || ! isset( $_POST['eco_membre_profil'] ) ) {
		return;
	}
	nocache_headers();
	$member = eco_membre_current();
	if ( ! $member ) {
		wp_safe_redirect( add_query_arg( 'redirect_to', home_url( '/compte/?modifier=1' ), home_url( '/connexion/' ) ) );
		exit;
	}
	if ( ! wp_verify_nonce( eco_membre_post( 'eco_membre_profil' ), eco_membre_profil_nonce_action() ) ) {
		wp_die( 'Session expirée. Recharge la page.', '', array( 'response' => 403 ) );
	}
	$error   = function ( $message ) {
		$GLOBALS['eco_membre_profil_error'] = $message;
	};
	$prenom  = sanitize_text_field( eco_membre_post( 'prenom' ) );
	$nom     = sanitize_text_field( eco_membre_post( 'nom' ) );
	$email   = eco_membre_email( eco_membre_post( 'email' ) );
	$actuel  = eco_membre_post( 'mot_de_passe_actuel' );
	$nouveau = eco_membre_post( 'nouveau_mot_de_passe' );
	if ( ! $prenom || ! $nom || mb_strlen( $prenom ) > 100 || mb_strlen( $nom ) > 100 || ! $email ) {
		$error( 'Vérifie ton prénom, ton nom et ton adresse e-mail.' );
		return;
	}
	if ( ! $actuel || strlen( $actuel ) > 4096 ) {
		$error( 'Indique ton mot de passe actuel pour confirmer les modifications.' );
		return;
	}
	if ( '' !== $nouveau && ! eco_membre_valid_password( $nouveau ) ) {
		$error( 'Le nouveau mot de passe doit comporter au moins 12 caractères, dont un chiffre.' );
		return;
	}
	if ( ! eco_membre_limit( 'profil', $member->email ) ) {
		$error( 'Trop de tentatives. Réessaie dans 15 minutes.' );
		return;
	}
	$user = get_userdata( $member->id );
	if ( ! $user || ! wp_check_password( $actuel, $user->user_pass, $user->ID ) ) {
		$error( 'Le mot de passe actuel est incorrect.' );
		return;
	}
	$autre = email_exists( $email );
	if ( $autre && (int) $autre !== $member->id ) {
		$error( 'Cette adresse e-mail est déjà utilisée.' );
		return;
	}
	$valeurs = array(
		'ID'           => $member->id,
		'first_name'   => $prenom,
		'last_name'    => $nom,
		'display_name' => $prenom,
		'nickname'     => $prenom,
		'user_email'   => $email,
	);
	if ( '' !== $nouveau ) {
		$valeurs['user_pass'] = $nouveau; // WordPress le hache et renouvelle la session.
	}
	if ( is_wp_error( wp_update_user( $valeurs ) ) ) {
		$error( 'Impossible d’enregistrer les modifications. Réessaie.' );
		return;
	}
	wp_safe_redirect( home_url( '/compte/?modifications=ok' ) );
	exit;
}
add_action( 'template_redirect', 'eco_membre_modifier_profil', 1 );

/* ---------- Supprimer son compte (RGPD, article 17) ---------- */

function eco_membre_suppression_nonce_action() {
	return 'eco_membre_suppression';
}

/** Supprime l'utilisateur et toutes ses métadonnées (bilan, défis). Jamais un compte d'équipe. */
function eco_membre_supprimer( $id ) {
	$user = get_userdata( (int) $id );
	if ( ! eco_membre_est_membre( $user ) ) {
		return false;
	}
	require_once ABSPATH . 'wp-admin/includes/user.php';
	return (bool) wp_delete_user( $user->ID );
}

function eco_membre_supprimer_compte() {
	if ( ! is_page( 'compte' ) || ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' || ! isset( $_POST['eco_membre_suppression'] ) ) {
		return;
	}
	nocache_headers();
	$member = eco_membre_current();
	if ( ! $member ) {
		wp_safe_redirect( add_query_arg( 'redirect_to', home_url( '/compte/?modifier=1' ), home_url( '/connexion/' ) ) );
		exit;
	}
	if ( ! wp_verify_nonce( eco_membre_post( 'eco_membre_suppression' ), eco_membre_suppression_nonce_action() ) ) {
		wp_die( 'Session expirée. Recharge la page.', '', array( 'response' => 403 ) );
	}
	$error  = function ( $message ) {
		$GLOBALS['eco_membre_suppression_error'] = $message;
	};
	$actuel = eco_membre_post( 'mot_de_passe_actuel' );
	if ( eco_membre_post( 'confirmation' ) !== '1' ) {
		$error( 'Coche la case pour confirmer que tu comprends que la suppression est définitive.' );
		return;
	}
	if ( ! $actuel || strlen( $actuel ) > 4096 ) {
		$error( 'Indique ton mot de passe pour confirmer la suppression.' );
		return;
	}
	if ( ! eco_membre_limit( 'suppression', $member->email ) ) {
		$error( 'Trop de tentatives. Réessaie dans 15 minutes.' );
		return;
	}
	$user = get_userdata( $member->id );
	if ( ! $user || ! wp_check_password( $actuel, $user->user_pass, $user->ID ) ) {
		$error( 'Le mot de passe est incorrect.' );
		return;
	}
	if ( ! eco_membre_supprimer( $member->id ) ) {
		$error( 'Ton compte n’a pas pu être supprimé. Réessaie ou écris-nous via le formulaire de contact.' );
		return;
	}
	wp_clear_auth_cookie();
	wp_set_current_user( 0 );
	wp_safe_redirect( home_url( '/compte/?suppression=ok' ) );
	exit;
}
add_action( 'template_redirect', 'eco_membre_supprimer_compte', 1 );
