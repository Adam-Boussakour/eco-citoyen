<?php
/**
 * Plugin Name: Éco-citoyen — Comptes
 * Description: Comptes, sessions et bilans des membres indépendants des utilisateurs WordPress.
 * Version: 1.0.0
 * Requires PHP: 7.4
 * Author: Équipe 11
 */
defined('ABSPATH') || exit;

function eco_membre_table($kind = 'utilisateurs') {
    global $wpdb;
    return $wpdb->prefix . 'eco_' . $kind;
}
function eco_membre_install() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $charset = $wpdb->get_charset_collate();
    $users = eco_membre_table();
    $sessions = eco_membre_table('sessions');
    $resets = eco_membre_table('recuperation');
    dbDelta("CREATE TABLE $users (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        email varchar(190) NOT NULL,
        prenom varchar(100) NOT NULL,
        nom varchar(100) NOT NULL,
        password_hash varchar(255) NOT NULL,
        created_at datetime NOT NULL,
        consent_at datetime DEFAULT NULL,
        legacy_id bigint(20) unsigned DEFAULT NULL,
        bilan longtext DEFAULT NULL,
        conseils longtext DEFAULT NULL,
        progression longtext DEFAULT NULL,
        PRIMARY KEY  (id),
        UNIQUE KEY email (email),
        UNIQUE KEY legacy_id (legacy_id)
    ) $charset;");
    dbDelta("CREATE TABLE $sessions (
        token_hash char(64) NOT NULL,
        member_id bigint(20) unsigned NOT NULL,
        expires_at datetime NOT NULL,
        PRIMARY KEY  (token_hash),
        KEY member_id (member_id),
        KEY expires_at (expires_at)
    ) $charset;");
    dbDelta("CREATE TABLE $resets (
        token_hash char(64) NOT NULL,
        member_id bigint(20) unsigned NOT NULL,
        expires_at datetime NOT NULL,
        PRIMARY KEY  (token_hash),
        KEY member_id (member_id),
        KEY expires_at (expires_at)
    ) $charset;");
    foreach (array($users, $sessions, $resets) as $table) {
        if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) !== $table) {
            wp_die('Impossible de créer les tables Éco-citoyen. Aucun compte WordPress n’a été modifié.');
        }
    }
    if (!wp_next_scheduled('eco_membre_cleanup')) {
        wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 'eco_membre_cleanup');
    }
}
register_activation_hook(__FILE__, 'eco_membre_install');
register_deactivation_hook(__FILE__, function () { wp_clear_scheduled_hook('eco_membre_cleanup'); });
add_action('eco_membre_cleanup', function () {
    global $wpdb;
    foreach (array('sessions', 'recuperation') as $kind) {
        $table = eco_membre_table($kind);
        $wpdb->query("DELETE FROM $table WHERE expires_at <= UTC_TIMESTAMP()");
    }
});
function eco_membre_token() { return bin2hex(random_bytes(32)); }
// Le préfixe __Host- exige HTTPS : sur un site local en http, le cookie garde le même nom sans ce préfixe.
function eco_membre_cookie_nom($name) {
    return is_ssl() ? $name : preg_replace('/^__Host-/', '', $name);
}
function eco_membre_cookie_read($name) {
    $name = eco_membre_cookie_nom($name);
    $value = $_COOKIE[$name] ?? '';
    return is_string($value) && preg_match('/^[a-f0-9]{64}$/D', $value) ? $value : '';
}
function eco_membre_cookie($name, $value, $expiry = 0) {
    if (headers_sent()) return false;
    $name = eco_membre_cookie_nom($name);
    $ok = setcookie($name, $value, array('expires'=>$expiry, 'path'=>'/', 'secure'=>is_ssl(), 'httponly'=>true, 'samesite'=>'Lax'));
    if ($ok) {
        if ($expiry && $expiry < time()) unset($_COOKIE[$name]);
        else $_COOKIE[$name] = $value;
    }
    return $ok;
}
function eco_membre_current() {
    global $wpdb;
    $token = eco_membre_cookie_read('__Host-eco_session');
    if (!$token) return null;
    $hash = hash('sha256', $token);
    if (isset($GLOBALS['eco_membre_cache'][$hash])) return $GLOBALS['eco_membre_cache'][$hash] ?: null;
    $users = eco_membre_table();
    $sessions = eco_membre_table('sessions');
    $member = $wpdb->get_row($wpdb->prepare("SELECT u.id,u.email,u.prenom,u.nom,u.bilan,u.created_at FROM $users u INNER JOIN $sessions s ON s.member_id=u.id WHERE s.token_hash=%s AND s.expires_at>UTC_TIMESTAMP() LIMIT 1", $hash));
    $GLOBALS['eco_membre_cache'][$hash] = $member ?: false;
    return $member ?: null;
}
function eco_membre_current_id() {
    $member = eco_membre_current();
    return $member ? (int) $member->id : 0;
}
function eco_membre_acces_coach() {
    return eco_membre_current_id() > 0 || current_user_can('edit_posts');
}
function eco_membre_logout() {
    global $wpdb;
    $token = eco_membre_cookie_read('__Host-eco_session');
    if ($token) $wpdb->delete(eco_membre_table('sessions'), array('token_hash'=>hash('sha256',$token)));
    $GLOBALS['eco_membre_cache'] = array();
    eco_membre_cookie('__Host-eco_session', '', time()-3600);
}
function eco_membre_start_session($id, $remember = false) {
    global $wpdb;
    $token = eco_membre_token();
    $expiry = time() + ($remember ? 30 * DAY_IN_SECONDS : 12 * HOUR_IN_SECONDS);
    eco_membre_logout();
    $hash = hash('sha256', $token);
    if (!$wpdb->insert(eco_membre_table('sessions'), array('token_hash'=>$hash, 'member_id'=>(int)$id, 'expires_at'=>gmdate('Y-m-d H:i:s', $expiry)))) {
        return new WP_Error('session', 'Impossible d’ouvrir ta session. Essaie de te connecter à nouveau.');
    }
    if (!eco_membre_cookie('__Host-eco_session',$token,$remember ? $expiry : 0)) {
        $wpdb->delete(eco_membre_table('sessions'), array('token_hash'=>$hash));
        return new WP_Error('session', 'Impossible d’ouvrir ta session. Réessaie.');
    }
    return true;
}
function eco_membre_visitor() {
    if (!eco_membre_cookie_read('__Host-eco_csrf')) eco_membre_cookie('__Host-eco_csrf', eco_membre_token(), 0);
}
add_action('template_redirect', function () {
    if (!is_page(array('inscription','connexion','coach','impact','bilan','compte'))) return;
    nocache_headers();
    eco_membre_visitor();
    if (is_page('connexion') && isset($_GET['eco_reset'])) header('Referrer-Policy: no-referrer');
    if (is_page('compte') && 'POST' === ($_SERVER['REQUEST_METHOD'] ?? '') && isset($_POST['eco_membre_logout'])) {
        if (!eco_membre_current_id() || !wp_verify_nonce(eco_membre_post('eco_membre_logout'), 'eco_membre_logout')) wp_die('Session expirée.', '', array('response'=>403));
        eco_membre_logout();
        wp_safe_redirect(home_url('/'));
        exit;
    }
}, 0);
add_filter('nonce_user_logged_out', function($uid,$action) {
    if (!in_array($action, array('eco_inscription','eco_connexion','eco_coach_bilan','eco_membre_reset','eco_membre_logout','eco_quiz'),true)) return $uid;
    $token = eco_membre_cookie_read('__Host-eco_session') ?: eco_membre_cookie_read('__Host-eco_csrf');
    return $token ? hash_hmac('sha256',$token,wp_salt('nonce')) : $uid;
},10,2);
function eco_membre_post($key) {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? wp_unslash($v) : '';
}
function eco_membre_email($email) {
    $email = strtolower(trim($email));
    return strlen($email)<=190 && is_email($email) ? $email : '';
}
function eco_membre_valid_password($pass) {
    return strlen($pass)<=256 && mb_strlen($pass)>=12 && preg_match('/[0-9]/',$pass);
}
function eco_membre_limit($action,$email) {
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $keys = array(
       array('eco_limit_' . hash_hmac('sha256',$action.'|ip|'.$ip,wp_salt('auth')),30),
       array('eco_limit_' . hash_hmac('sha256',$action.'|email|'.$email,wp_salt('auth')),6)
    );
    foreach ($keys as $pair) if ((int)get_transient($pair[0]) >= $pair[1]) return false;
    foreach ($keys as $pair) set_transient($pair[0], (int)get_transient($pair[0])+1, 15*MINUTE_IN_SECONDS);
    return true;
}
function eco_membre_by_email($email) {
    global $wpdb;
    $table = eco_membre_table();
    return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE email=%s LIMIT 1",$email));
}
function eco_membre_register($values,$password) {
    global $wpdb;
    $email = eco_membre_email($values['email'] ?? '');
    if (!$email || !eco_membre_valid_password($password) || empty($values['conditions']))
        return new WP_Error('validation','Vérifie les informations du formulaire.');
    if (!eco_membre_limit('register',$email)) return new WP_Error('rate','Trop de tentatives. Réessaie dans 15 minutes.');
    if (eco_membre_by_email($email) || get_user_by('email',$email) || username_exists($email))
        return new WP_Error('exists','Un compte existe déjà avec cette adresse. Connecte-toi plutôt.');
    $prenom = sanitize_text_field($values['prenom'] ?? '');
    $nom = sanitize_text_field($values['nom'] ?? '');
    if (!$prenom || !$nom || mb_strlen($prenom)>100 || mb_strlen($nom)>100)
        return new WP_Error('validation','Indique un prénom et un nom de 100 caractères maximum.');
    $ok = $wpdb->insert(eco_membre_table(), array('email'=>$email,'prenom'=>$prenom,'nom'=>$nom,'password_hash'=>wp_hash_password($password),'created_at'=>gmdate('Y-m-d H:i:s'),'consent_at'=>gmdate('Y-m-d H:i:s')));
    if (!$ok) return new WP_Error('save','Ton compte n’a pas pu être créé. Réessaie ou connecte-toi.');
    return eco_membre_start_session((int)$wpdb->insert_id);
}
function eco_membre_login($email,$password,$remember=false) {
    global $wpdb;
    $email = eco_membre_email($email);
    $generic = new WP_Error('invalid','L’adresse e-mail ou le mot de passe est incorrect.');
    if (!$email || !$password || strlen($password)>4096) return $generic;
    if (!eco_membre_limit('login',$email)) return new WP_Error('rate','Trop de tentatives. Réessaie dans 15 minutes.');
    $member = eco_membre_by_email($email);
    if (!$member) {
        // Migration opportuniste uniquement après vérification du mot de passe de l'ancien abonné.
        // Aucun compte d'équipe, aucun compte WordPress n'est modifié ou supprimé.
        $legacy = get_user_by('email',$email);
        if (!$legacy || array_values($legacy->roles) !== array('subscriber') || user_can($legacy,'edit_posts') || !wp_check_password($password,$legacy->user_pass,$legacy->ID)) {
            // Coût approximativement similaire pour une adresse inconnue.
            wp_hash_password($password);
            return $generic;
        }
        $bilan = get_user_meta($legacy->ID,'eco_bilan',true);
        $ok = $wpdb->insert(eco_membre_table(),array(
            'email'=>$email,'prenom'=>mb_substr(sanitize_text_field($legacy->first_name ?: $legacy->display_name),0,100),
            'nom'=>mb_substr(sanitize_text_field($legacy->last_name),0,100),
            'password_hash'=>wp_hash_password($password),'created_at'=>gmdate('Y-m-d H:i:s'),
            'legacy_id'=>(int)$legacy->ID,'bilan'=>is_array($bilan)?wp_json_encode($bilan):null
        ));
        if (!$ok) return new WP_Error('migration','Connexion indisponible. Réessaie.');
        $member = eco_membre_by_email($email);
    } elseif (!wp_check_password($password,$member->password_hash)) return $generic;
    if (!$member) return $generic;
    return eco_membre_start_session((int)$member->id,$remember);
}
function eco_membre_bilan() {
    $member = eco_membre_current();
    if (!$member || !$member->bilan) return null;
    $record = json_decode($member->bilan,true);
    return is_array($record) && is_array($record['reponses'] ?? null) ? $record : null;
}
function eco_membre_save_bilan($record) {
    global $wpdb;
    $id = eco_membre_current_id();
    if (!$id || !is_array($record)) return false;
    $saved = $wpdb->update(eco_membre_table(),array('bilan'=>wp_json_encode($record)),array('id'=>$id));
    $GLOBALS['eco_membre_cache'] = array();
    return false !== $saved;
}
function eco_membre_reset_url() { return add_query_arg('eco_reset','1',home_url('/connexion/')); }

function eco_membre_reset_request($email) {
    global $wpdb;
    $email=eco_membre_email($email);
    if (!$email || !eco_membre_limit('reset',$email)) return;
    $member=eco_membre_by_email($email);
    if (!$member) return;
    $token=eco_membre_token();
    $table=eco_membre_table('recuperation');
    $wpdb->delete($table,array('member_id'=>(int)$member->id));
    if (!$wpdb->insert($table,array('token_hash'=>hash('sha256',$token),'member_id'=>(int)$member->id,'expires_at'=>gmdate('Y-m-d H:i:s',time()+30*MINUTE_IN_SECONDS)))) return;
    $url=add_query_arg('token',$token,eco_membre_reset_url());
    wp_mail($member->email,'Réinitialiser ton mot de passe Éco-citoyen',"Tu as demandé un nouveau mot de passe. Ce lien expire dans 30 minutes :\n\n".$url."\n\nSi tu n'es pas à l'origine de cette demande, ignore cet e-mail.");
}
function eco_membre_reset_password($token,$password) {
    global $wpdb;
    if (!preg_match('/^[a-f0-9]{64}$/D',$token) || !eco_membre_valid_password($password)) return false;
    $table=eco_membre_table('recuperation');
    $hash=hash('sha256',$token);
    $member_id=$wpdb->get_var($wpdb->prepare("SELECT member_id FROM $table WHERE token_hash=%s AND expires_at>UTC_TIMESTAMP()",$hash));
    if (!$member_id) return false;
    // Consommer le jeton une seule fois.
    if (1 !== $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE token_hash=%s AND expires_at>UTC_TIMESTAMP()",$hash))) return false;
    if (false === $wpdb->update(eco_membre_table(),array('password_hash'=>wp_hash_password($password)),array('id'=>(int)$member_id))) return false;
    $wpdb->delete($table,array('member_id'=>(int)$member_id));
    $wpdb->delete(eco_membre_table('sessions'),array('member_id'=>(int)$member_id));
    return true;
}
function eco_membre_reset_form() {
    static $rendered = null;
    if (null !== $rendered) return $rendered;
    $raw = $_GET['token'] ?? '';
    $token = is_string($raw) && preg_match('/^[a-f0-9]{64}$/D',$raw) ? $raw : '';
    $message='';
    if ('POST' === ($_SERVER['REQUEST_METHOD'] ?? '') && isset($_POST['eco_membre_reset_nonce'])) {
        if (!wp_verify_nonce(eco_membre_post('eco_membre_reset_nonce'),'eco_membre_reset')) $message='Session expirée. Recharge la page.';
        elseif ($token) {
            $message=eco_membre_reset_password($token,eco_membre_post('mot_de_passe')) ? 'Mot de passe modifié. Tu peux te connecter.' : 'Lien invalide ou expiré, ou mot de passe insuffisant. Demande un nouveau lien si nécessaire.';
        } else {
            eco_membre_reset_request(eco_membre_post('email'));
            $message='Si cette adresse correspond à un compte Éco-citoyen, un lien de récupération te sera envoyé.';
        }
    }
    ob_start(); ?>
    <form class="eco-compte-formulaire" action="<?php echo esc_url($token ? add_query_arg('token',$token,eco_membre_reset_url()) : eco_membre_reset_url()); ?>" method="post">
      <h2><?php echo $token ? 'Choisir un nouveau mot de passe' : 'Mot de passe oublié ?'; ?></h2>
      <?php if ($message) : ?><p role="status"><?php echo esc_html($message); ?></p><?php endif; ?>
      <?php if ($token) : ?>
        <p class="eco-champ"><label for="eco-reset-mdp">Nouveau mot de passe</label><input id="eco-reset-mdp" name="mot_de_passe" type="password" minlength="12" maxlength="256" autocomplete="new-password" required><small>12 caractères minimum, dont un chiffre.</small></p>
      <?php else : ?>
        <p class="eco-champ"><label for="eco-reset-email">Adresse e-mail</label><input id="eco-reset-email" name="email" type="email" autocomplete="email" required></p>
      <?php endif; ?>
      <?php wp_nonce_field('eco_membre_reset','eco_membre_reset_nonce'); ?>
      <button type="submit" class="wp-element-button"><?php echo $token ? 'Modifier le mot de passe' : 'Envoyer le lien'; ?></button>
      <p><a href="<?php echo esc_url(home_url('/connexion/')); ?>">Revenir à la connexion</a></p>
    </form>
    <?php return $rendered = ob_get_clean();
}
// Traitement du formulaire de réinitialisation avant affichage, sans créer de compte WP.
// Le traitement est déclenché dans le shortcode; aucune écriture de cookie n'est nécessaire.
add_shortcode('eco_membre_compte', function() {
    $member=eco_membre_current();
    ob_start(); ?>
    <section class="eco-surface has-surface-background-color has-background" style="padding:clamp(20px,4vw,36px);max-width:1000px;margin:2rem auto;border-radius:20px">
      <?php if (!$member) : ?>
        <h2>Mon espace Éco-citoyen</h2><p>Connecte-toi pour retrouver ton bilan et suivre tes progrès.</p>
        <a class="wp-element-button" href="<?php echo esc_url(add_query_arg('redirect_to',home_url('/compte/'),home_url('/connexion/'))); ?>">Me connecter</a>
        <p><a href="<?php echo esc_url(home_url('/inscription/')); ?>">Créer mon compte</a></p>
      <?php else : $bilan=eco_membre_bilan(); ?>
        <h2>Bonjour <?php echo esc_html($member->prenom); ?> !</h2>
        <p><?php echo esc_html($member->email); ?></p>
        <?php $points = function_exists('eco_defis_points_membre') ? eco_defis_points_membre((int)$member->id) : 0; ?>
        <?php if ($bilan && isset($bilan['score'])) : ?>
            <p><strong>Ton score actuel : <?php echo esc_html(min(100,max(0,(int)$bilan['score'])+$points)); ?>/100</strong></p>
            <?php if ($points>0) : ?><p>Score du questionnaire : <?php echo esc_html((int)$bilan['score']); ?>/100 · +<?php echo esc_html($points); ?> points de défis.</p><?php endif; ?>
        <?php else : ?><p>Tu n’as pas encore enregistré de bilan.</p><?php if ($points>0) : ?><p>Points gagnés grâce aux défis : <?php echo esc_html($points); ?></p><?php endif; ?><?php endif; ?>
        <p><a class="wp-element-button" href="<?php echo esc_url(home_url('/coach/')); ?>">Découvrir mon impact</a></p>
        <form action="<?php echo esc_url(home_url('/compte/')); ?>" method="post">
          <?php wp_nonce_field('eco_membre_logout','eco_membre_logout'); ?>
          <button type="submit" class="wp-element-button eco-bouton-contour">Me déconnecter</button>
        </form>
      <?php endif; ?>
    </section>
    <?php return ob_get_clean();
});
add_filter('the_content',function($content) {
    if (is_page('compte') && !is_admin() && trim(wp_strip_all_tags($content))==='') return do_shortcode('[eco_membre_compte]');
    return $content;
},20);
add_action('admin_menu',function() {
    add_menu_page('Comptes Éco-citoyen','Comptes Éco-citoyen','manage_options','eco-comptes','eco_membre_admin','dashicons-groups',58);
});
function eco_membre_admin() {
    if (!current_user_can('manage_options')) wp_die('Accès refusé.');
    global $wpdb;
    $table=eco_membre_table();
    $total=(int)$wpdb->get_var("SELECT COUNT(*) FROM $table");
    $page=max(1,(int)($_GET['paged'] ?? 1));
    $rows=$wpdb->get_results($wpdb->prepare("SELECT id,prenom,nom,email,created_at,legacy_id,bilan FROM $table ORDER BY id DESC LIMIT 50 OFFSET %d",($page-1)*50));
    echo '<div class="wrap"><h1>Comptes Éco-citoyen</h1><p>Comptes du site uniquement : '.esc_html($total).'. Les administrateurs WordPress sont séparés.</p><table class="widefat striped"><thead><tr><th>ID</th><th>Prénom</th><th>Nom</th><th>Adresse e-mail</th><th>Inscription (UTC)</th><th>Dernier score</th><th>Origine</th></tr></thead><tbody>';
    foreach ($rows as $row) {
        $bilan=json_decode($row->bilan ?? '',true);
        echo '<tr><td>'.esc_html($row->id).'</td><td>'.esc_html($row->prenom).'</td><td>'.esc_html($row->nom).'</td><td>'.esc_html($row->email).'</td><td>'.esc_html($row->created_at).'</td><td>'.esc_html(isset($bilan['score']) ? $bilan['score'].'/100' : '—').'</td><td>'.($row->legacy_id ? 'Ancien abonné' : 'Compte Éco-citoyen').'</td></tr>';
    }
    if (!$rows) echo '<tr><td colspan="7">Aucun compte Éco-citoyen pour le moment.</td></tr>';
    echo '</tbody></table>';
    if ($page>1) echo '<p><a href="'.esc_url(add_query_arg(array('page'=>'eco-comptes','paged'=>$page-1),admin_url('admin.php'))).'">Précédent</a></p>';
    if ($page*50<$total) echo '<p><a href="'.esc_url(add_query_arg(array('page'=>'eco-comptes','paged'=>$page+1),admin_url('admin.php'))).'">Suivant</a></p>';
    echo '</div>';
}

// Modification du profil : limitée au membre connecté, avec revalidation du mot de passe.
function eco_membre_profil_nonce_action(){return 'eco_membre_profil_'.hash('sha256',eco_membre_cookie_read('__Host-eco_session'));}
function eco_membre_modifier_profil(){
    global $wpdb;
    if(!is_page('compte')||($_SERVER['REQUEST_METHOD']??'')!=='POST'||!isset($_POST['eco_membre_profil']))return;
    nocache_headers();
    $member=eco_membre_current();
    if(!$member){wp_safe_redirect(add_query_arg('redirect_to',home_url('/compte/?modifier=1'),home_url('/connexion/')));exit;}
    if(!wp_verify_nonce(eco_membre_post('eco_membre_profil'),eco_membre_profil_nonce_action()))wp_die('Session expirée. Recharge la page.','',array('response'=>403));
    $error=function($message){$GLOBALS['eco_membre_profil_error']=$message;};
    $prenom=sanitize_text_field(eco_membre_post('prenom'));
    $nom=sanitize_text_field(eco_membre_post('nom'));
    $email=eco_membre_email(eco_membre_post('email'));
    $actuel=eco_membre_post('mot_de_passe_actuel');$nouveau=eco_membre_post('nouveau_mot_de_passe');
    if(!$prenom||!$nom||mb_strlen($prenom)>100||mb_strlen($nom)>100||!$email){$error('Vérifie ton prénom, ton nom et ton adresse e-mail.');return;}
    if(!$actuel||strlen($actuel)>4096){$error('Indique ton mot de passe actuel pour confirmer les modifications.');return;}
    if($nouveau!==''&&!eco_membre_valid_password($nouveau)){$error('Le nouveau mot de passe doit comporter au moins 12 caractères, dont un chiffre.');return;}
    if(!eco_membre_limit('profil',$member->email)){$error('Trop de tentatives. Réessaie dans 15 minutes.');return;}
    $table=eco_membre_table();$id=(int)$member->id;
    $row=$wpdb->get_row($wpdb->prepare("SELECT id,prenom,nom,email,password_hash FROM $table WHERE id=%d LIMIT 1",$id));
    if(!$row||!wp_check_password($actuel,$row->password_hash)){$error('Le mot de passe actuel est incorrect.');return;}
    $changeEmail=$email!==$row->email;
    if($changeEmail&&(eco_membre_by_email($email)||get_user_by('email',$email)||username_exists($email))){$error('Cette adresse e-mail est déjà utilisée.');return;}
    $values=array('prenom'=>$prenom,'nom'=>$nom,'email'=>$email);
    if($nouveau!=='')$values['password_hash']=wp_hash_password($nouveau);
    if($prenom!==$row->prenom||$nom!==$row->nom||$changeEmail||$nouveau!==''){
        $changed=$wpdb->update($table,$values,array('id'=>$id,'password_hash'=>$row->password_hash,'email'=>$row->email));
        if($changed!==1){$error('Impossible d’enregistrer les modifications. Réessaie.');return;}
        $GLOBALS['eco_membre_cache']=array();
        if($changeEmail||$nouveau!==''){
            $wpdb->delete(eco_membre_table('recuperation'),array('member_id'=>$id));
            $wpdb->delete(eco_membre_table('sessions'),array('member_id'=>$id));
            $session=eco_membre_start_session($id);
            if(is_wp_error($session)){wp_safe_redirect(add_query_arg('redirect_to',home_url('/compte/'),home_url('/connexion/')));exit;}
        }
    }
    wp_safe_redirect(home_url('/compte/?modifications=ok'));exit;
}
add_action('template_redirect','eco_membre_modifier_profil',1);

// Suppression du compte par le membre lui-même (droit à l'effacement, RGPD art. 17).
// Revalidation du mot de passe et case de confirmation ; tout est effacé : profil, bilan, défis, sessions, liens de récupération.
function eco_membre_suppression_nonce_action(){return 'eco_membre_suppression_'.hash('sha256',eco_membre_cookie_read('__Host-eco_session'));}
function eco_membre_supprimer($id){
    global $wpdb;
    $id=(int)$id;
    if($id<=0)return false;
    $legacy=(int)$wpdb->get_var($wpdb->prepare('SELECT legacy_id FROM '.eco_membre_table().' WHERE id=%d',$id));
    $wpdb->delete(eco_membre_table('sessions'),array('member_id'=>$id));
    $wpdb->delete(eco_membre_table('recuperation'),array('member_id'=>$id));
    if(1!==$wpdb->delete(eco_membre_table(),array('id'=>$id)))return false;
    // Ancien abonné WordPress migré : son compte d'origine est aussi supprimé, sinon il pourrait recréer le compte en se reconnectant.
    if($legacy){
        $user=get_user_by('id',$legacy);
        if($user&&array_values($user->roles)===array('subscriber')&&!user_can($user,'edit_posts')){
            require_once ABSPATH.'wp-admin/includes/user.php';
            wp_delete_user($legacy);
        }
    }
    $GLOBALS['eco_membre_cache']=array();
    return true;
}
function eco_membre_supprimer_compte(){
    if(!is_page('compte')||($_SERVER['REQUEST_METHOD']??'')!=='POST'||!isset($_POST['eco_membre_suppression']))return;
    nocache_headers();
    $member=eco_membre_current();
    if(!$member){wp_safe_redirect(add_query_arg('redirect_to',home_url('/compte/?modifier=1'),home_url('/connexion/')));exit;}
    if(!wp_verify_nonce(eco_membre_post('eco_membre_suppression'),eco_membre_suppression_nonce_action()))wp_die('Session expirée. Recharge la page.','',array('response'=>403));
    $error=function($message){$GLOBALS['eco_membre_suppression_error']=$message;};
    $actuel=eco_membre_post('mot_de_passe_actuel');
    if(eco_membre_post('confirmation')!=='1'){$error('Coche la case pour confirmer que tu comprends que la suppression est définitive.');return;}
    if(!$actuel||strlen($actuel)>4096){$error('Indique ton mot de passe pour confirmer la suppression.');return;}
    if(!eco_membre_limit('suppression',$member->email)){$error('Trop de tentatives. Réessaie dans 15 minutes.');return;}
    global $wpdb;
    $hash=$wpdb->get_var($wpdb->prepare('SELECT password_hash FROM '.eco_membre_table().' WHERE id=%d LIMIT 1',(int)$member->id));
    if(!$hash||!wp_check_password($actuel,$hash)){$error('Le mot de passe est incorrect.');return;}
    if(!eco_membre_supprimer((int)$member->id)){$error('Ton compte n’a pas pu être supprimé. Réessaie ou écris-nous via le formulaire de contact.');return;}
    eco_membre_cookie('__Host-eco_session','',time()-3600);
    wp_safe_redirect(home_url('/compte/?suppression=ok'));exit;
}
add_action('template_redirect','eco_membre_supprimer_compte',1);
