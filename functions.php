<?php
require_once get_stylesheet_directory() . '/inc/inscription.php';
require_once get_stylesheet_directory() . '/inc/connexion.php';
require_once get_stylesheet_directory() . '/inc/bilan.php';

add_action( 'init', function () {
    wp_enqueue_block_style( 'core/group', array(
        'handle' => 'eco-card',
        'src'    => get_stylesheet_directory_uri() . '/assets/css/components/card.css',
        'path'   => get_stylesheet_directory() . '/assets/css/components/card.css',
    ) );
} );

function eco_enqueue_hero_styles() {
    $relative_path = '/assets/css/components/hero.css';

    wp_enqueue_style(
        'eco-hero',
        get_stylesheet_directory_uri() . $relative_path,
        array(),
        filemtime( get_stylesheet_directory() . $relative_path )
    );
}
add_action( 'enqueue_block_assets', 'eco_enqueue_hero_styles' );

function eco_enqueue_site_chrome() {
    $relative_path = '/assets/css/components/site-chrome.css';
    wp_enqueue_style(
        'eco-site-chrome',
        get_stylesheet_directory_uri() . $relative_path,
        array(),
        filemtime( get_stylesheet_directory() . $relative_path )
    );
}
add_action( 'enqueue_block_assets', 'eco_enqueue_site_chrome' );

function eco_mark_current_navigation_link( $html, $block ) {
    $attributes = $block['attrs'] ?? array();
    if ( ! preg_match( '/(?:^|\s)eco-nav-(?:accueil|impact|conseils|defis|progres)(?:\s|$)/', $attributes['className'] ?? '' ) ) {
        return $html;
    }

    $current_url = ( is_front_page() || is_page( 'accueil' ) ) ? home_url( '/' ) : ( is_page() ? get_permalink() : '' );
    $link_url    = $attributes['url'] ?? '';
    if ( ! $current_url || ! $link_url || untrailingslashit( $current_url ) !== untrailingslashit( home_url( $link_url ) ) ) {
        return $html;
    }

    $link = new WP_HTML_Tag_Processor( $html );
    if ( $link->next_tag( 'a' ) ) {
        $link->set_attribute( 'aria-current', 'page' );
    }
    return $link->get_updated_html();
}
add_filter( 'render_block_core/navigation-link', 'eco_mark_current_navigation_link', 10, 2 );

function eco_enqueue_contact_styles() {
    $relative_path = '/assets/css/components/form.css';

    wp_enqueue_style(
        'eco-contact-form',
        get_stylesheet_directory_uri() . $relative_path,
        array(),
        filemtime( get_stylesheet_directory() . $relative_path )
    );
}
add_action( 'enqueue_block_assets', 'eco_enqueue_contact_styles' );

function eco_enqueue_home_styles() {
    $relative_path = '/assets/css/components/accueil.css';
    $directory = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();

    foreach ( array( 'commun', 'impact' ) as $component ) {
        $component_path = '/assets/css/components/' . $component . '.css';
        wp_enqueue_style( 'eco-' . $component, $uri . $component_path, array(), filemtime( $directory . $component_path ) );
    }

    wp_enqueue_style(
        'eco-home',
        get_stylesheet_directory_uri() . $relative_path,
        array( 'eco-hero', 'eco-contact-form' ),
        filemtime( get_stylesheet_directory() . $relative_path )
    );
}
add_action( 'enqueue_block_assets', 'eco_enqueue_home_styles', 20 );

function eco_render_motif() {
    $id = wp_unique_id( 'eco-motif-feuilles-' );

    return sprintf(
        '<svg class="eco-motif-dessin" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="%1$s" patternUnits="userSpaceOnUse" width="160" height="120"><rect class="eco-motif-feuille" x="24" y="16" width="48" height="48"/><rect class="eco-motif-feuille" x="104" y="76" width="48" height="48"/><rect class="eco-motif-feuille" x="104" y="-44" width="48" height="48"/></pattern></defs><rect width="100%%" height="100%%" fill="url(#%1$s)"/></svg>',
        esc_attr( $id )
    );
}
add_shortcode( 'eco_motif', 'eco_render_motif' );

function eco_enqueue_impact_script() {
    if ( ! is_page( 'impact' ) ) {
        return;
    }

    $path = '/assets/js/impact.js';
    wp_enqueue_script( 'eco-impact', get_stylesheet_directory_uri() . $path, array(), filemtime( get_stylesheet_directory() . $path ), true );
}
add_action( 'wp_enqueue_scripts', 'eco_enqueue_impact_script' );

/**
 * Zone contact : fond blanc + motif de feuilles vertes (comme l'introduction), sauf sur Mon impact et Mon bilan (fond blanc uni).
 */
function eco_zone_contact_motif( $html, $block ) {
    $classes = $block['attrs']['className'] ?? '';
    if ( ! preg_match( '/(?:^|\s)eco-zone-contact(?:\s|$)/', $classes ) ) {
        return $html;
    }

    $tags = new WP_HTML_Tag_Processor( $html );
    if ( ! $tags->next_tag() ) {
        return $html;
    }
    $tags->add_class( 'eco-motif' );
    $tags->add_class( 'eco-zone-contact--motif' );

    // La section du formulaire ne doit pas masquer le motif.
    while ( $tags->next_tag( array( 'class_name' => 'eco-contact' ) ) ) {
        $tags->remove_class( 'has-surface-background-color' );
        $tags->remove_class( 'has-background' );
    }

    $motif = eco_render_motif();
    return preg_replace_callback(
        '/^\s*<[^>]+>/',
        function ( $match ) use ( $motif ) {
            return $match[0] . $motif;
        },
        $tags->get_updated_html(),
        1
    );
}
add_filter( 'render_block_core/group', 'eco_zone_contact_motif', 10, 2 );

/**
 * Branche animée de l'accueil, de l'inscription et de la connexion (section « Qui sommes-nous » / « Pourquoi agir à Bruxelles ? »).
 * Pour la retirer : supprimer cette fonction, assets/js/branche.js et le bloc CSS correspondant dans accueil.css.
 */
function eco_enqueue_branche_script() {
    if ( ! ( is_front_page() || is_page( array( 'accueil', ECO_PAGE_INSCRIPTION, ECO_PAGE_CONNEXION ) ) ) ) {
        return;
    }

    $path = '/assets/js/branche.js';
    wp_enqueue_script( 'eco-branche', get_stylesheet_directory_uri() . $path, array(), filemtime( get_stylesheet_directory() . $path ), true );
}
add_action( 'wp_enqueue_scripts', 'eco_enqueue_branche_script' );

/**
 * Page Inscription : styles de l'encadré « Créer mon compte » (voir inc/inscription.php).
 */
function eco_enqueue_inscription_styles() {
    $relative_path = '/assets/css/components/inscription.css';

    wp_enqueue_style(
        'eco-inscription',
        get_stylesheet_directory_uri() . $relative_path,
        array( 'eco-contact-form', 'eco-home' ),
        filemtime( get_stylesheet_directory() . $relative_path )
    );
}
add_action( 'enqueue_block_assets', 'eco_enqueue_inscription_styles', 30 );

/**
 * Page Connexion : compléments propres à l'encadré « Me connecter » (voir inc/connexion.php).
 */
function eco_enqueue_connexion_styles() {
    $relative_path = '/assets/css/components/connexion.css';

    wp_enqueue_style(
        'eco-connexion',
        get_stylesheet_directory_uri() . $relative_path,
        array( 'eco-inscription' ),
        filemtime( get_stylesheet_directory() . $relative_path )
    );
}
add_action( 'enqueue_block_assets', 'eco_enqueue_connexion_styles', 30 );

/**
 * Page Mon bilan : encadré du résultat (voir inc/bilan.php).
 */
function eco_enqueue_bilan_styles() {
    $relative_path = '/assets/css/components/bilan.css';

    wp_enqueue_style(
        'eco-bilan',
        get_stylesheet_directory_uri() . $relative_path,
        array( 'eco-inscription' ),
        filemtime( get_stylesheet_directory() . $relative_path )
    );
}
add_action( 'enqueue_block_assets', 'eco_enqueue_bilan_styles', 30 );

/**
 * Les blocs shortcode du modele Compte sont hors du filtre the_content.
 * Execute les shortcodes des sections communes lorsqu'ils sont dans ce modele.
 */
function eco_render_compte_shortcode( $html ) {
    if ( is_page_template( 'eco-compte' ) && ( has_shortcode( $html, 'contact-form-7' ) || has_shortcode( $html, 'eco_motif' ) ) ) {
        return do_shortcode( $html );
    }
    return $html;
}
add_filter( 'render_block_core/shortcode', 'eco_render_compte_shortcode' );


/** Parcours Coach : réutilise le questionnaire, le bilan et le formulaire Eco IA. */
function eco_coach_url() {
    return eco_url_page( 'coach' );
}

add_action( 'template_redirect', function () {
    if ( is_page( 'impact' ) && 'GET' === $_SERVER['REQUEST_METHOD'] ) {
        wp_safe_redirect( eco_coach_url() );
        exit;
    }
    if ( is_page( array( 'coach', 'conseils' ) ) ) { nocache_headers(); }
    if ( is_page( array( 'coach', 'conseils' ) ) && ! ( function_exists('eco_membre_current_id') && eco_membre_current_id() > 0 ) ) {
        $destination = is_page( 'conseils' ) ? eco_url_page( 'conseils' ) : eco_coach_url();
        wp_safe_redirect( add_query_arg( 'redirect_to', rawurlencode( $destination ), eco_url_page( ECO_PAGE_INSCRIPTION ) ) );
        exit;
    }
}, 1 );

// Les liens existants (Accueil, navigation, pied de page) pointent vers le Coach.
add_filter( 'render_block', function ( $html, $block ) {
    if ( is_admin() || false === strpos( $html, 'impact' ) ) { return $html; }
    $tags = new WP_HTML_Tag_Processor( $html );
    $old = untrailingslashit( eco_url_page( 'impact' ) );
    while ( $tags->next_tag( 'a' ) ) {
        $href = $tags->get_attribute( 'href' );
        if ( is_string( $href ) && in_array( untrailingslashit( $href ), array( '/impact', $old ), true ) ) {
            $tags->set_attribute( 'href', eco_coach_url() );
            if ( is_page( 'coach' ) && 'core/navigation-link' === ( $block['blockName'] ?? '' ) ) {
                $tags->set_attribute( 'aria-current', 'page' );
            }
        }
    }
    return $tags->get_updated_html();
}, 30, 2 );

// Les anciennes redirections de connexion et d'inscription restent compatibles.
add_filter( 'wp_redirect', function ( $location ) {
    if ( is_string( $location ) && in_array( untrailingslashit( $location ), array( '/impact', untrailingslashit( eco_url_page( 'impact' ) ) ), true ) ) {
        return eco_coach_url();
    }
    return $location;
} );

function eco_coach_quiz_block( $blocks ) {
    foreach ( $blocks as $block ) {
        if ( 'core/html' === $block['blockName'] && false !== strpos( $block['innerHTML'], 'eco-quiz-formulaire' ) ) {
            return $block['innerHTML'];
        }
        if ( ! empty( $block['innerBlocks'] ) ) {
            $found = eco_coach_quiz_block( $block['innerBlocks'] );
            if ( $found ) { return $found; }
        }
    }
    return '';
}

/** Sections réutilisables du Coach, composées à partir des patterns Gutenberg existants. */
function eco_coach_pattern_source( $slug ) {
    $registry = WP_Block_Patterns_Registry::get_instance();
    if ( $registry->is_registered( $slug ) ) {
        $pattern = $registry->get_registered( $slug );
        if ( ! empty( $pattern['content'] ) ) { return $pattern['content']; }
    }
    return '';
}
function eco_coach_section_block( $blocks, $class ) {
    foreach ( $blocks as $block ) {
        $classes = preg_split( '/\s+/', $block['attrs']['className'] ?? '' );
        if ( in_array( $class, $classes, true ) ) { return serialize_block( $block ); }
        if ( ! empty( $block['innerBlocks'] ) ) {
            $section = eco_coach_section_block( $block['innerBlocks'], $class );
            if ( $section ) { return $section; }
        }
    }
    return '';
}
function eco_coach_pattern_apres() {
    return str_replace(
        array( 'Comment ça marche ?', 'Comprends ton impact', 'Réponds à quelques questions<br>sur tes habitudes.', 'Trouve ton prochain geste', 'Découvre des conseils adaptés<br>à tes réponses.', 'Passe à l’action', 'Choisis un défi et suis tes progrès<br>à ton rythme.' ),
        array( 'Et après le questionnaire ?', 'Ton bilan', 'Comprends ton impact.', 'Tes conseils', 'Découvre des actions adaptées.', 'Tes défis', 'Passe à l’action à ton rythme.' ),
        str_replace( 'eco-how-it-works', 'eco-how-it-works eco-parcours-cartes', eco_coach_pattern_source( 'eco-citoyen/comment-ca-marche' ) )
    );
}
function eco_coach_pattern_calcul() {
    $section = eco_coach_section_block( parse_blocks( eco_coach_pattern_source( 'eco-citoyen/bilan' ) ), 'eco-how-it-works' );
    // Le score actuel est un barème de réponses, pas une comparaison directe à une base de données publique.
    return str_replace( array( 'eco-how-it-works', 'Des sources fiables', 'Tes réponses sont comparées<br>à des données publiques.' ), array( 'eco-how-it-works eco-parcours-cartes', 'Un barème transparent', 'Chaque réponse vaut 0, 50 ou 100 points.' ), $section );
}
add_action( 'init', function () {
    $patterns = array(
        'coach-apres-questionnaire' => array( 'Éco-citoyen — Et après le questionnaire ?', eco_coach_pattern_apres() ),
        'coach-calcul-bilan' => array( 'Éco-citoyen — Comment est calculé ton bilan ?', eco_coach_pattern_calcul() ),
    );
    foreach ( $patterns as $slug => $pattern ) {
        if ( $pattern[1] ) { register_block_pattern( 'eco-citoyen/' . $slug, array( 'title' => $pattern[0], 'categories' => array( 'featured' ), 'content' => $pattern[1] ) ); }
    }
}, 30 );
function eco_coach_render_complement( $slug ) {
    return do_shortcode( do_blocks( eco_coach_pattern_source( 'eco-citoyen/' . $slug ) ) );
}
function eco_coach_render_contact() {
    $contact = eco_coach_pattern_source( 'eco-citoyen/contact' );
    $blocks = '<!-- wp:group {"align":"full","className":"eco-zone-contact","backgroundColor":"surface","layout":{"type":"default"}} --><div class="wp-block-group alignfull eco-zone-contact has-surface-background-color has-background"><!-- wp:group {"className":"eco-contenu-large","layout":{"type":"default"}} --><div class="wp-block-group eco-contenu-large">' . $contact . '</div><!-- /wp:group --></div><!-- /wp:group -->';
    return do_shortcode( do_blocks( $blocks ) );
}

/** Le questionnaire et le bilan restent sur le Coach. */
function eco_coach_bilan_url() { return add_query_arg( 'bilan', '1', eco_coach_url() ); }
function eco_coach_has_member() { return function_exists( 'eco_membre_current_id' ) && eco_membre_current_id() > 0; }
function eco_coach_initial_bilan() { return (bool) eco_bilan_reponses_enregistrees(); } // Un membre qui a déjà un bilan le retrouve directement.
function eco_coach_render_questionnaire() {
    if ( ! eco_coach_has_member() ) { return ''; }
    $page = get_page_by_path( 'impact' );
    $quiz = $page ? eco_coach_quiz_block( parse_blocks( $page->post_content ) ) : '';
    if ( ! $quiz ) { return '<p>Le questionnaire est momentanément indisponible.</p>'; }
    $saved = eco_coach_initial_bilan();
    $conseils = esc_url( add_query_arg( array( 'generer' => wp_create_nonce( 'eco_coach_bilan' ), 'ecologis_mode' => 'ia' ), eco_url_page( 'conseils' ) ) );
    return '<div id="eco-coach-parcours" class="eco-impact"><div class="eco-impact-introduction eco-motif has-fond-background-color has-background">' . eco_render_motif() . '<div class="eco-contenu-large"><div data-coach-quiz' . ( $saved ? ' hidden' : '' ) . '>' . $quiz . '</div><section data-coach-bilan class="eco-surface has-surface-background-color has-background eco-coach-panel"' . ( $saved ? '' : ' hidden' ) . ' aria-labelledby="eco-coach-bilan-titre"><header class="eco-quiz-entete"><h1 id="eco-coach-bilan-titre" tabindex="-1">Mon bilan</h1><a class="eco-quiz-retour" href="' . esc_url( home_url( '/' ) ) . '" aria-label="Retour à l’accueil"><img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/retour.svg' ) . '" alt="" width="24" height="24"></a><p>Découvre ton score et les habitudes que tu peux améliorer.</p></header><div data-coach-bilan-resultat>' . ( $saved ? eco_render_bilan() : '' ) . '</div><p class="eco-coach-confidentialite">Si tu demandes tes conseils personnalisés, tes trois réponses seront transmises à Claude (Anthropic), sans ton nom ni ton adresse e-mail.</p><div class="eco-coach-actions"><button type="button" class="wp-element-button eco-quiz-precedent eco-bouton-contour" data-coach-reprendre>Modifier mes réponses</button><a class="wp-element-button" href="' . $conseils . '">Voir mes conseils personnalisés</a></div></section><p data-coach-error role="alert" hidden></p><div data-coach-complement="quiz"' . ( $saved ? ' hidden' : '' ) . '>' . eco_coach_render_complement( 'coach-apres-questionnaire' ) . '</div><div data-coach-complement="bilan"' . ( $saved ? '' : ' hidden' ) . '>' . eco_coach_render_complement( 'coach-calcul-bilan' ) . '</div></div></div>' . eco_coach_render_contact() . '</div>';
}
add_shortcode( 'eco_coach_questionnaire', 'eco_coach_render_questionnaire' );
// La page Conseils utilise le bloc IA officiel, correctement initialisé par son extension.
function eco_coach_ai_inputs( $answers ) {
    if ( ! is_array( $answers ) ) { return array(); }
    $map = array(
        'trajet' => array( 'q1', array( 'voiture'=>'voiture', 'transport'=>'transports-en-commun', 'marche-velo'=>'velo-ou-marche' ) ),
        'frequence' => array( 'q2', array( '0-1'=>'0-1-jour', '2-3'=>'2-3-jours', '4-plus'=>'4-jours-ou-plus' ) ),
        'viande' => array( 'q3', array( '0-1'=>'0-1-repas', '2-4'=>'2-4-repas', '5-plus'=>'5-repas-ou-plus' ) ),
    );
    $out = array();
    foreach ( $map as $key => $def ) { if ( ! isset( $def[1][$answers[$key] ?? ''] ) ) { return array(); } $out[$def[0]] = $def[1][$answers[$key]]; }
    return $out;
}
add_filter( 'the_content', function ( $content ) {
    if ( ! eco_coach_has_member() || false !== strpos( $content, 'id="eco-coach-parcours"' ) ) { return $content; }
    if ( is_page( 'coach' ) ) { return eco_coach_render_questionnaire(); }
    if ( ! is_page( 'conseils' ) ) { return $content; }
    $answers = eco_bilan_reponses_enregistrees();
    $back = esc_url( eco_coach_bilan_url() );
    if ( ! $answers ) {
        return '<div id="eco-coach-parcours" class="eco-impact"><div class="eco-impact-introduction eco-motif has-fond-background-color has-background">' . eco_render_motif() . '<div class="eco-contenu-large"><section class="eco-surface has-surface-background-color has-background eco-coach-panel"><h1>Mes conseils personnalisés</h1><p>Termine d’abord ton questionnaire pour obtenir des conseils adaptés à tes habitudes.</p><a class="wp-element-button" href="' . esc_url( eco_coach_url() ) . '">Découvrir mon impact</a></section></div></div>' . eco_coach_render_contact() . '</div>';
    }
    if ( false === strpos( $content, 'data-ecologis="coach"' ) ) { $content .= do_shortcode( '[eco_ia_coach]' ); }
    $resultat = eco_bilan_resultat( $answers, eco_defis_points_membre() );
    $levels = array( 1 => 'À améliorer', 2 => 'En bonne voie', 3 => 'Exemplaire' );
    return '<div id="eco-coach-parcours" class="eco-impact"><div class="eco-impact-introduction eco-motif has-fond-background-color has-background">' . eco_render_motif() . '<div class="eco-contenu-large"><section data-coach-ia data-score="' . esc_attr( $resultat['score'] ) . '" data-level="' . esc_attr( $levels[$resultat['niveau']] ) . '" class="eco-surface has-surface-background-color has-background eco-coach-panel" aria-labelledby="eco-coach-ia-titre"><h1 id="eco-coach-ia-titre" tabindex="-1">Mes conseils personnalisés</h1><div data-conseils-demande><p class="eco-coach-confidentialite">Tes trois réponses seront transmises à Claude (Anthropic), sans ton nom ni ton adresse e-mail, pour générer tes conseils.</p></div>' . $content . '<div class="eco-coach-actions"><a class="wp-element-button eco-quiz-precedent" data-coach-retour-bilan href="' . $back . '">Retour à mon bilan</a><button type="button" class="wp-element-button eco-bouton-contour" data-coach-relancer>Afficher mes conseils</button></div><p data-coach-error role="alert" hidden></p></section></div></div>' . eco_coach_render_contact() . '</div>';
}, 99 );

function eco_coach_ajax_bilan() {
    if ( ! ( function_exists('eco_membre_current_id') && eco_membre_current_id() > 0 ) || ! check_ajax_referer( 'eco_coach_bilan', 'nonce', false ) ) {
        wp_send_json_error( array( 'message' => 'Ta session a expiré. Recharge la page.' ), 403 );
    }
    $reponses = array();
    foreach ( eco_bilan_questions() as $nom => $question ) {
        $raw = $_POST[ $nom ] ?? '';
        $choix = is_string( $raw ) ? sanitize_key( wp_unslash( $raw ) ) : '';
        if ( ! isset( $question['reponses'][ $choix ] ) ) {
            wp_send_json_error( array( 'message' => 'Vérifie tes trois réponses.' ), 400 );
        }
        $reponses[ $nom ] = $choix;
    }
    $resultat = eco_bilan_resultat( $reponses );
    $record = array( 'reponses' => $reponses, 'score' => $resultat['score'], 'date' => current_time( 'mysql' ) );
    if ( ! eco_membre_save_bilan( $record ) ) { wp_send_json_error( array( 'message' => 'Impossible de sauvegarder ton bilan. Réessaie.' ), 500 ); }
    $html = eco_render_bilan();
    wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_eco_coach_bilan', 'eco_coach_ajax_bilan' );
add_action( 'wp_ajax_nopriv_eco_coach_bilan', 'eco_coach_ajax_bilan' );

add_filter( 'body_class', function ( $classes ) {
    if ( is_page( array( 'coach', 'conseils', 'defis', 'detail-du-defi', 'mes-defis-en-cours', 'progres', 'historique-des-defis', 'compte' ) ) ) { $classes[] = 'eco-coach-parcours-page'; if ( current_user_can( 'edit_posts' ) ) { $classes[] = 'eco-coach-team'; } }
    return $classes;
} );

add_action( 'wp_head', function () {
    if ( ! is_page( array( 'coach', 'conseils', 'defis', 'detail-du-defi', 'mes-defis-en-cours', 'progres', 'historique-des-defis', 'compte' ) ) ) { return; }
    ?>
    <style>
    .eco-coach-parcours-page main { margin-top:0 !important; }
    .eco-coach-parcours-page main > .wp-block-group { padding:0 !important; }
    .eco-coach-parcours-page main .wp-block-post-title { display:none; }
    .eco-coach-parcours-page main .entry-content.alignfull { margin-inline:0 !important; width:100% !important; max-width:100% !important; padding-inline:0 !important; }
    #eco-coach-parcours .eco-coach-panel h1[tabindex="-1"]:focus { outline:none; }
    #eco-coach-parcours .ecologis { max-width:none; width:100%; }
    #eco-coach-parcours .ecologis__cartes { display:grid; grid-template-columns:1fr; gap:16px; }
    #eco-coach-parcours .ecologis__carte { padding:clamp(16px,2.4vw,24px); border:0; border-radius:14px; background:var(--wp--preset--color--surface,#fff); }
    .eco-coach-parcours-page:not(.eco-coach-team) #eco-coach-parcours .ecologis__bascule { display:none; }
    #eco-coach-parcours .eco-coach-confidentialite { font-size:0.9rem; }
    #eco-coach-parcours { width:100%; max-width:none; }
    #eco-coach-parcours [hidden] { display:none !important; }
    #eco-coach-parcours .eco-coach-panel { border:0; } /* Rayon, marges intérieures et ombre : composant .eco-surface (commun.css, accueil.css). */
    #eco-coach-parcours .eco-coach-panel h1 { margin-top:0; }
    #eco-coach-parcours .eco-coach-actions { display:flex; flex-wrap:wrap; gap:16px; justify-content:space-between; margin-top:24px; }
    #eco-coach-parcours .eco-coach-actions button { cursor:pointer; }
    #eco-coach-parcours .ecologis__formulaire { display:none !important; }
    #eco-coach-parcours .ecologis__accroche, #eco-coach-parcours .ecologis__titre { display:none; }
    #eco-coach-parcours [data-coach-error] { padding:12px; color:var(--wp--preset--color--erreur,#B33B36); background:white; border-radius:8px; }
    #eco-coach-parcours .eco-quiz-instruction:has(+ .eco-quiz-validation:not([hidden])) { margin-block-end:0; }
    #eco-coach-parcours .eco-quiz-validation { color:var(--wp--preset--color--erreur,#B33B36); margin-block:4px 0; }
    #eco-coach-parcours .eco-quiz-choix:has(input:checked) { border-color:var(--wp--preset--color--principale,#257A4B); }
    </style>
    <?php
} );

add_action( 'wp_footer', function () {
    if ( ! is_page( 'coach' ) || ! ( function_exists('eco_membre_current_id') && eco_membre_current_id() > 0 ) ) { return; }
    $config = array( 'ajax' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'eco_coach_bilan' ), 'saved' => eco_coach_initial_bilan() ? eco_bilan_reponses_enregistrees() : array() );
    ?>
    <script>
    (function () {
        const config = <?php echo wp_json_encode( $config ); ?>;
        function init() {
            const root = document.querySelector('#eco-coach-parcours');
            if (!root) return;
            const quiz = root.querySelector('[data-coach-quiz]');
            const bilan = root.querySelector('[data-coach-bilan]');
            const form = quiz.querySelector('.eco-quiz-formulaire');
            const questions = Array.from(form.querySelectorAll('[data-eco-question]'));
            const error = root.querySelector('[data-coach-error]');
            if (questions.length !== 3) { return; }
            let index = 0, answers = {...config.saved}, busy = false;
            form.querySelectorAll('input[type="radio"]').forEach(r=>{if(answers[r.name]===r.value)r.checked=true;});
            // Une erreur de sélection reste dans la question active, sous son texte d'aide.
            const validationErrors = questions.map((question, i) => {
                const notice = document.createElement('p');
                notice.className = 'eco-quiz-instruction eco-quiz-validation';
                notice.id = 'eco-coach-validation-'+i;
                notice.setAttribute('role','alert');
                notice.hidden = true;
                const instruction = question.querySelector('.eco-quiz-instruction');
                const actions = question.querySelector('.eco-quiz-actions');
                if (instruction) instruction.insertAdjacentElement('afterend',notice);
                else if (actions) actions.before(notice);
                else question.append(notice);
                return notice;
            });
            const clearError = () => {
                error.hidden = true; error.textContent = '';
                validationErrors.forEach(notice => {notice.hidden = true; notice.textContent = '';});
            };
            form.addEventListener('change', e => {
                if (e.target.matches('input[type="radio"]')) clearError();
            });
            function fail(message) { error.textContent = message; error.hidden = false; error.scrollIntoView({block:'nearest'}); }
            function show(panel) {
                [quiz,bilan].forEach(el => {el.hidden = el !== panel;});
                const phase = panel === quiz ? 'quiz' : 'bilan';
                root.querySelectorAll('[data-coach-complement]').forEach(el => {el.hidden = el.dataset.coachComplement !== phase;});
                clearError();
                const heading = panel.querySelector('h1');
                if (heading) {heading.setAttribute('tabindex','-1');heading.focus({preventScroll:true});}
                root.scrollIntoView({block:'start',behavior:'smooth'});
            }
            function step(n, focus) {
                index = n;
                questions.forEach((q,i) => {q.hidden = i !== n; q.disabled = i !== n;});
                root.querySelectorAll('[data-eco-conseil]').forEach((el,i) => {el.hidden = i !== n;});
                const progress = root.querySelector('#eco-quiz-progression');
                progress.value = n+1;
                root.querySelector('[data-eco-quiz-step]').textContent = 'Question '+(n+1)+' sur 3 · '+questions[n].dataset.ecoTheme;
                root.querySelector('[data-eco-quiz-percent]').textContent = Math.round((n+1)/3*100)+' %';
                clearError();
                if (focus) questions[n].querySelector('legend').focus();
            }
            form.noValidate = true;
            form.addEventListener('submit',async e => {
                e.preventDefault();
                if (busy) return;
                const choice = questions[index].querySelector('input[type="radio"]:checked');
                if (!choice) {
                    const notice = validationErrors[index];
                    notice.hidden = false;
                    notice.textContent = 'Choisis une réponse avant de continuer.';
                    questions[index].querySelector('input').focus({preventScroll:true});
                    return;
                }
                answers[choice.name] = choice.value;
                if (index < questions.length-1) {step(index+1,true);return;}
                const button = questions[index].querySelector('button[type="submit"]');
                busy=true;button.disabled=true;const original=button.textContent;button.textContent='Calcul en cours…';
                try {
                    const data = new URLSearchParams({action:'eco_coach_bilan',nonce:config.nonce,...answers});
                    const resp = await fetch(config.ajax,{method:'POST',credentials:'same-origin',body:data});
                    const result = await resp.json();
                    if (!result.success || !result.data.html) throw new Error(result.data?.message || 'Le bilan n’a pas pu être calculé.');
                    bilan.querySelector('[data-coach-bilan-resultat]').innerHTML=result.data.html;
                    show(bilan);
                } catch (err) {fail(err.message || 'Une erreur est survenue. Réessaie.');}
                finally {busy=false;button.disabled=false;button.textContent=original;}
            });
            form.querySelectorAll('[data-eco-quiz-back]').forEach(b=>b.addEventListener('click',()=>step(Math.max(0,index-1),true)));
            root.querySelector('[data-coach-reprendre]').addEventListener('click',()=>{show(quiz);step(0,true);});
            step(0,false);
        }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded',init); else init();
    })();
    </script>
    <?php
}, 99 );


/** Présentation des conseils du Coach selon la maquette : une proposition mise en avant, les autres pistes à droite. */
add_action( 'wp_head', function () {
    if ( ! is_page( array( 'coach', 'conseils' ) ) ) { return; }
    ?>
    <style>
    #eco-coach-parcours .eco-coach-conseils-entete { display:grid; grid-template-columns:minmax(0,1fr) auto auto; align-items:start; gap:12px 18px; padding-bottom:22px; border-bottom:1px solid #D7E1D9; }
    #eco-coach-parcours .eco-coach-conseils-entete h1 { font-size:clamp(1.65rem,2.4vw,2.2rem); margin:0 0 8px; line-height:1.2; }
    #eco-coach-parcours .eco-coach-conseils-entete p { margin:0; color:#526A5A; font-size:1rem; }
    #eco-coach-parcours .eco-coach-score-puce { display:inline-flex; align-items:center; white-space:nowrap; background:var(--wp--preset--color--fond,#E1F2E8); color:#257A4B; border-radius:100px; padding:6px 12px; font-size:.8rem; margin-top:5px; }
    #eco-coach-parcours [data-coach-ia] .ecologis { margin:0; max-width:none; }
    #eco-coach-parcours [data-coach-ia] .ecologis__resultat { margin-top:22px; }
    #eco-coach-parcours .eco-coach-conseils-grille { display:grid; grid-template-columns:minmax(0,1fr) minmax(0,1fr); align-items:start; gap:28px; }
    #eco-coach-parcours .eco-coach-conseils-grille .ecologis__carte { padding:0; margin:0; border:0; border-radius:0; background:transparent; min-width:0; }
    #eco-coach-parcours .eco-coach-conseil-principal { display:flex; flex-direction:column; gap:12px; }
    #eco-coach-parcours .eco-coach-recommande { align-self:flex-start; display:inline-flex; align-items:center; gap:5px; color:#fff; background:#257A4B; padding:4px 12px; border-radius:999px; font-size:.78rem; font-weight:600; }
    #eco-coach-parcours .eco-coach-conseil-titre { display:flex; align-items:center; gap:14px; }
    #eco-coach-parcours .eco-coach-conseil-titre h4 { margin:0; font-size:1.12rem; line-height:1.35; }
    #eco-coach-parcours .eco-coach-conseil-picto { background:#E1F2E8; border-radius:50%; width:50px; height:50px; display:grid; place-items:center; flex:0 0 50px; }
    #eco-coach-parcours .eco-coach-conseil-picto img { width:24px; height:24px; }
    #eco-coach-parcours .eco-coach-conseils-grille p { margin:0; line-height:1.5; }
    #eco-coach-parcours .eco-coach-conseil-principal .ecologis__pour-vous { padding:14px 16px; border:0; border-radius:8px; background:#E1F2E8; color:#246840; font-size:.95rem; }
    #eco-coach-parcours .eco-coach-conseil-principal .ecologis__pour-vous strong { display:block; margin-bottom:5px; }
    #eco-coach-parcours .eco-coach-conseil-principal .ecologis__precaution { font-size:.83rem; color:#526A5A; }
    #eco-coach-parcours .eco-coach-defis-lien { align-self:flex-start; display:inline-flex; justify-content:center; min-width:min(100%,240px); text-decoration:none; text-align:center; }
    #eco-coach-parcours .eco-coach-autres-pistes { border-left:1px solid #D7E1D9; padding-left:28px; min-width:0; }
    #eco-coach-parcours .eco-coach-autres-pistes h3 { margin:0 0 8px; font-size:1.12rem; }
    #eco-coach-parcours .eco-coach-autres-pistes .ecologis__carte { padding:16px 0; border-bottom:1px solid #D7E1D9; }
    #eco-coach-parcours .eco-coach-autres-pistes .ecologis__carte:last-child { border-bottom:0; }
    #eco-coach-parcours .eco-coach-autres-pistes .eco-coach-conseil-titre { align-items:flex-start; }
    #eco-coach-parcours .eco-coach-autres-pistes .eco-coach-conseil-picto { width:44px; height:44px; flex-basis:44px; }
    #eco-coach-parcours .eco-coach-autres-pistes .eco-coach-conseil-picto img { width:21px; height:21px; }
    #eco-coach-parcours .eco-coach-autres-pistes .eco-coach-resume { margin-left:58px; margin-top:3px; color:#526A5A; font-size:.94rem; }
    #eco-coach-parcours .eco-coach-autres-pistes .eco-coach-pourquoi { margin:8px 0 0 58px; font-size:.9rem; color:#257A4B; }
    #eco-coach-parcours .eco-coach-pourquoi summary { cursor:pointer; font-weight:600; }
    #eco-coach-parcours .eco-coach-pourquoi .ecologis__pour-vous { margin-top:8px; border:0; padding:10px 12px; border-radius:8px; background:#E1F2E8; }
    #eco-coach-parcours .eco-coach-autres-pistes .ecologis__precaution { margin:8px 0 0 58px; font-size:.8rem; color:#526A5A; }
    #eco-coach-parcours .eco-coach-transparence { border-top:1px solid #D7E1D9; margin-top:22px; padding-top:14px; font-size:.83rem; color:#526A5A; }
    #eco-coach-parcours .eco-coach-transparence p { margin:4px 0; }
    #eco-coach-parcours .eco-coach-transparence .ecologis__encouragement { font-style:normal; }
    #eco-coach-parcours .eco-coach-demo { margin:18px 0 0; color:#526A5A; font-size:.84rem; }
    #eco-coach-parcours .eco-coach-demo summary { cursor:pointer; }
    #eco-coach-parcours .eco-coach-demo .ecologis__bascule { margin:10px 0 0; }
    #eco-coach-parcours [data-coach-ia] .eco-coach-actions { justify-content:flex-end; margin-top:15px; }
    @media (max-width:1023px) {
        #eco-coach-parcours .eco-coach-conseils-entete { grid-template-columns:minmax(0,1fr) auto; gap:12px; }
        #eco-coach-parcours .eco-coach-score-puce { grid-column:1; grid-row:2; justify-self:start; margin:0; white-space:normal; }
        #eco-coach-parcours .eco-coach-retour-icone { grid-column:2; grid-row:1; }
        #eco-coach-parcours .eco-coach-conseils-grille { grid-template-columns:1fr; gap:22px; }
        #eco-coach-parcours .eco-coach-autres-pistes { border-left:0; border-top:1px solid #D7E1D9; padding:20px 0 0; }
        #eco-coach-parcours .eco-coach-defis-lien { align-self:stretch; }
    }
    </style>
    <?php
}, 101 );

add_action( 'wp_footer', function () {
    if ( ! is_page( 'conseils' ) || ! eco_coach_has_member() ) { return; }
    $assets = get_stylesheet_directory_uri() . '/assets/img/impact/';
    ?>
    <script>
    (function(){
      const assets = <?php echo wp_json_encode( $assets ); ?>;
      const defis = <?php echo wp_json_encode( eco_url_page( 'defis' ) ); ?>;
      const conseilsInputs = <?php echo wp_json_encode( eco_coach_ai_inputs( eco_bilan_reponses_enregistrees() ) ); ?>;
      const autoGenerate = <?php echo isset( $_GET['generer'] ) && is_string( $_GET['generer'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['generer'] ) ), 'eco_coach_bilan' ) ? 'true' : 'false'; ?>;
      function initConseils(){
        const root = document.querySelector('#eco-coach-parcours');
        const panel = root?.querySelector('[data-coach-ia]');
        const result = panel?.querySelector('.ecologis__resultat');
        if(!panel || !result) return;
        const elt = (tag, cls, text) => {const e=document.createElement(tag); if(cls)e.className=cls; if(text)e.textContent=text; return e;};
        const heading = panel.querySelector('h1');
        const header = elt('div','eco-coach-conseils-entete');
        const headingText = elt('div');
        const subtitle = elt('p','','Voici des conseils choisis pour toi, à partir de ton bilan.');
        const badge = elt('span','eco-coach-score-puce');
        badge.hidden=true;
        const back = panel.querySelector('[data-coach-retour-bilan]');
        heading.before(header); headingText.append(heading,subtitle); header.append(headingText,badge,back);
        back.className='eco-quiz-retour eco-coach-retour-icone'; back.setAttribute('aria-label','Retour à mon bilan'); back.replaceChildren();
        const backImg=elt('img'); backImg.src=assets+'retour.svg'; backImg.alt=''; back.append(backImg);
        const score=panel.dataset.score, level=panel.dataset.level;
        badge.hidden=!score; if(score)badge.textContent='Ton bilan : '+score+'/100'+(level?' · '+level:'');
        function iconFor(title){
          const label=title.toLowerCase();
          if(/vélo|velo|marche|pied|trajet court/.test(label))return 'velo.svg';
          if(/tram|bus|transport|métro|metro/.test(label))return 'transport.svg';
          if(/voiture|covoit|automobile/.test(label))return 'voiture.svg';
          if(/repas|viande|végét|veget|légumineuse|alimentation|cuisine/.test(label))return 'assiette.svg';
          return 'conseil.svg';
        }
        function decorate(){
          const cards=result.querySelector('.ecologis__cartes');
          if(!cards||cards.dataset.coachDesign)return;
          const articles=Array.from(cards.querySelectorAll(':scope > .ecologis__carte'));
          if(!articles.length)return;
          cards.dataset.coachDesign='1';
          const grid=elt('div','eco-coach-conseils-grille');
          cards.before(grid); cards.hidden=true;
          const primary=articles[0]; primary.classList.add('eco-coach-conseil-principal');
          const others=elt('section','eco-coach-autres-pistes');
          const otherTitle=elt('h3','','Autres pistes');others.append(otherTitle);
          articles.forEach((card,i)=>{
            const title=card.querySelector('h4');
            if(title){const titleRow=elt('div','eco-coach-conseil-titre');const icon=elt('span','eco-coach-conseil-picto');const img=elt('img');img.src=assets+iconFor(title.textContent);img.alt='';icon.append(img);title.before(titleRow);titleRow.append(icon,title);}
            const summary=Array.from(card.children).find(e=>e.tagName==='P'&&!e.classList.contains('ecologis__pour-vous')&&!e.classList.contains('ecologis__precaution'));
            if(summary)summary.classList.add('eco-coach-resume');
            const why=card.querySelector('.ecologis__pour-vous');
            if(why){const strong=why.querySelector('strong');if(strong)strong.textContent='Pourquoi ?';}
            if(i===0){
              card.prepend(elt('span','eco-coach-recommande','✓ Recommandé pour toi'));
              const link=elt('a','wp-element-button eco-coach-defis-lien','Voir les défis'); link.href=defis;card.append(link);grid.append(card);
            }else{
              if(why){const info=elt('details','eco-coach-pourquoi');info.append(elt('summary','','Pourquoi ce conseil ?'));why.before(info);info.append(why);const strong=why.querySelector('strong');if(strong)strong.remove();}
              others.append(card);
            }
          });
          if(articles.length>1)grid.append(others);
          const oldHeading=Array.from(result.children).find(e=>e.tagName==='H3');if(oldHeading)oldHeading.hidden=true;
          const transparency=elt('div','eco-coach-transparence');
          Array.from(result.children).filter(e=>e.tagName==='P').forEach(e=>transparency.append(e));
          result.append(transparency);
        }
        const demo=panel.querySelector('.ecologis__bascule');
        const version=panel.querySelector('.ecologis__version');
        const mention=panel.querySelector('.ecologis__mention');
        if(mention){mention.classList.add('eco-coach-transparence');result.after(mention);}
        if(demo && document.body.classList.contains('eco-coach-team')){
          const details=elt('details','eco-coach-demo');details.append(elt('summary','','Options de démonstration IA')); if(version)details.append(version);details.append(demo);result.parentElement.append(details);
        }else if(version){version.hidden=true;}
        new MutationObserver(decorate).observe(result,{childList:true,subtree:true});decorate();
        const form=panel.querySelector('.ecologis__formulaire');
        const action=panel.querySelector('[data-coach-relancer]');
        const notice=panel.querySelector('[data-conseils-demande]');
        const error=panel.querySelector('[data-coach-error]');
        function requestAdvice(){
          if(!form || !action)return;
          const button=form.querySelector('button[type="submit"]');
          if(!button || button.disabled)return;
          for(const [name,value] of Object.entries(conseilsInputs)){
            const radio=Array.from(form.querySelectorAll('input[type="radio"]')).find(r=>r.name===name && r.value===value);
            if(!radio){error.hidden=false;error.textContent='Impossible de retrouver les réponses. Reviens à ton bilan.';return;}
            radio.checked=true;radio.dispatchEvent(new Event('change',{bubbles:true}));
          }
          if(Object.keys(conseilsInputs).length!==3)return;
          error.hidden=true;
          form.requestSubmit(button);
          action.textContent='Actualiser mes conseils';
        }
        if(action)action.addEventListener('click',requestAdvice);
        if(autoGenerate){
          // Le clic sur le bouton du bilan constitue la demande explicite.
          const start=()=>{ const url=new URL(location.href); url.searchParams.delete('generer'); history.replaceState(null,'',url.href); requestAdvice(); };
          if(document.readyState==='complete')setTimeout(start,0);else window.addEventListener('load',start,{once:true});
        }
      }
      if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initConseils);else initConseils();
    })();
    </script>
    <?php
}, 101 );

/** Le parcours normal des conseils démarre avec Claude. Le commutateur de démonstration reste utilisable lors d'un rechargement volontaire. */
add_action( 'wp_head', function () {
    if ( ! is_page( 'conseils' ) ) return;
    ?>
    <script>
    (function(){
      try {
        const u=new URL(location.href);
        const nav=performance.getEntriesByType('navigation')[0];
        if(!u.searchParams.has('ecologis_mode') && (!nav || nav.type!=='reload')) sessionStorage.removeItem('ecologis-mode');
      } catch(e) {}
    })();
    </script>
    <?php
}, 0 );

/** Catalogue de défis, indépendant d'Eco IA. Chaque élément utilise le même composant. */
function eco_defis_catalogue() {
    return array(
      'bouger' => array('photo_slug'=>'defi-bouger-autrement','photo_alt'=>'Cycliste et piéton dans une rue de Bruxelles','category'=>'deplacements','title'=>'Bouger autrement','description'=>'Remplace deux trajets courts en voiture par la marche ou le vélo.','level'=>'Facile','duration'=>'1 semaine','steps'=>array('Repère deux trajets courts que tu pourrais faire autrement.','Choisis la marche, le vélo ou les transports en commun.','Réalise tes deux trajets et note ce qui a changé.'),'goal'=>'Tu as remplacé deux trajets en voiture, sur des itinéraires sûrs et faisables.'),
      'transports' => array('category'=>'deplacements','title'=>'Tester les transports en commun','description'=>'Remplace un trajet en voiture par le tram, le bus ou le métro.','level'=>'Moyen','duration'=>'1 semaine','steps'=>array('Choisis un trajet que tu fais régulièrement en voiture.','Vérifie l’itinéraire et le titre de transport.','Teste le trajet en transports en commun.'),'goal'=>'Tu as testé au moins un trajet en transports en commun.'),
      'covoiturage' => array('category'=>'deplacements','title'=>'Partager un trajet','description'=>'Covoiture avec quelqu’un plutôt que de rouler seul·e.','level'=>'Moyen','duration'=>'1 semaine','steps'=>array('Repère un trajet que quelqu’un de ton entourage fait aussi.','Organisez un trajet partagé à un horaire qui vous convient.','Réalisez le trajet ensemble.'),'goal'=>'Tu as partagé au moins un trajet en voiture avec une personne de confiance.'),
      'actif' => array('category'=>'deplacements','title'=>'Garder de bonnes habitudes','description'=>'Continue à te déplacer à pied, à vélo ou en transports en commun.','level'=>'Facile','duration'=>'1 semaine','steps'=>array('Choisis deux moments pour marcher ou pédaler en sécurité.','Combine la marche avec les transports si cela te convient.','Réalise tes deux déplacements et repère ce qui te facilite la vie.'),'goal'=>'Tu as réalisé deux déplacements actifs cette semaine.'),
      'vegetal' => array('photo_slug'=>'defi-repas-vegetal','photo_alt'=>'Une personne prépare un repas de légumes et de pois chiches','category'=>'alimentation','title'=>'Un repas végétal','description'=>'Prépare un repas sans viande avec une recette simple.','level'=>'Facile','duration'=>'1 semaine','steps'=>array('Choisis une recette végétale qui te plaît.','Prépare les ingrédients.','Cuisine ou partage ton repas végétal.'),'goal'=>'Tu as préparé ou dégusté au moins un repas végétal cette semaine.'),
      'proteines' => array('photo_slug'=>'defi-proteines-vegetales','photo_alt'=>'Lentilles, pois chiches, haricots, tofu et petits pois','category'=>'alimentation','title'=>'Varier ses protéines végétales','description'=>'Découvre deux sources de protéines végétales différentes.','level'=>'Facile','duration'=>'1 semaine','steps'=>array('Choisis deux ingrédients parmi lentilles, pois chiches, haricots ou tofu.','Trouve une recette simple pour chacun.','Cuisine ou goûte les deux recettes.'),'goal'=>'Tu as mangé deux sources de protéines végétales différentes cette semaine.'),
      'portions' => array('photo_slug'=>'defi-plus-de-vegetal','photo_alt'=>'Une assiette garnie de légumes colorés','category'=>'alimentation','title'=>'Plus de végétal dans l’assiette','description'=>'Garde tes habitudes et complète ton assiette avec davantage de légumes.','level'=>'Facile','duration'=>'1 semaine','steps'=>array('Choisis un repas que tu apprécies.','Ajoute des légumes, des légumineuses ou des féculents à ton plat.','Essaie cette version et adapte-la à tes goûts.'),'goal'=>'Tu as essayé une assiette plus végétale et équilibrée.'),
      'saison' => array('category'=>'alimentation','title'=>'Manger local et de saison','description'=>'Choisis un fruit ou un légume local et de saison pour tes prochaines courses.','level'=>'Facile','duration'=>'1 semaine','steps'=>array('Repère les produits de saison.','Choisis un produit local adapté à ton budget.','Prépare-le dans un plat ou une collation.'),'goal'=>'Tu as choisi et goûté un produit local de saison.')
    );
}
/** Contrôle des réponses avec les règles du questionnaire, sans dépendance au plugin IA. */
function eco_defis_reponses_valides( $reponses ) {
    if ( ! is_array($reponses) ) return false;
    foreach ( eco_bilan_questions() as $cle => $question ) {
        if ( ! isset($reponses[$cle]) || ! is_string($reponses[$cle]) || ! isset($question['reponses'][$reponses[$cle]]) ) return false;
    }
    return count($reponses) === 3;
}
/** Classement déterministe : 3 × 3 × 3 possibilités, sans appel externe. */
function eco_defis_classer( $reponses ) {
    $scores = array('bouger'=>0,'transports'=>0,'covoiturage'=>0,'actif'=>0,'vegetal'=>0,'proteines'=>0,'portions'=>0,'saison'=>0);
    if ( ! eco_defis_reponses_valides($reponses) ) return array_keys($scores);
    $trajet = $reponses['trajet']; $frequence = array('0-1'=>0,'2-3'=>1,'4-plus'=>2)[$reponses['frequence']]; $viande = $reponses['viande'];
    $scores['bouger'] = $trajet==='voiture' ? 8 + 2*$frequence : 1 + $frequence;
    $scores['transports'] = ($trajet==='voiture' ? 5 : 2) + 3*$frequence;
    $scores['covoiturage'] = $frequence ? 4 + 3*$frequence : 1;
    $scores['actif'] = $trajet==='voiture' ? 2 : 8 - $frequence;
    $scores['vegetal'] = array('0-1'=>2,'2-4'=>8,'5-plus'=>11)[$viande];
    $scores['proteines'] = array('0-1'=>10,'2-4'=>6,'5-plus'=>7)[$viande];
    $scores['portions'] = array('0-1'=>1,'2-4'=>4,'5-plus'=>9)[$viande];
    $scores['saison'] = array('0-1'=>7,'2-4'=>5,'5-plus'=>4)[$viande];
    arsort($scores,SORT_NUMERIC); return array_keys($scores);
}
function eco_defis_photo( $defi, $vedette = false, $personnalise = false ) {
    $slug = $defi['photo_slug'] ?? ('defi-' . $defi['category']);
    $media = get_page_by_path( $slug, OBJECT, 'attachment' );
    $photo = $media && wp_attachment_is_image($media->ID) ? wp_get_attachment_image( $media->ID, 'large', false, array('class'=>'eco-defi-photo','alt'=> $defi['photo_alt'] ?? ($defi['category']==='deplacements' ? 'Tram et cyclistes à Bruxelles' : 'Fruits et légumes sur un étal de marché')) ) : '';
    return '<figure class="eco-defi-photo-cadre">' . ( $photo ?: '<span class="eco-defi-photo-attente">Photo à ajouter</span>' ) . ($vedette && $personnalise ? '<span class="eco-defi-badge-recommande">Conseillé d’après ton bilan</span>' : '') . '</figure>';
}
function eco_defis_badges( $defi, $vedette = false ) {
    return '<div class="eco-defi-badges"><span class="eco-defi-badge">'.esc_html($defi['level']).'</span><span class="eco-defi-badge">'.esc_html($defi['duration']).'</span>'.($vedette?'<span class="eco-defi-badge">'.count($defi['steps']).' étapes</span>':'').'<span class="eco-defi-badge">+10 points</span></div>';
}
function eco_defis_etapes( $defi ) {
    $html = '<ol class="eco-defi-etapes">'; foreach($defi['steps'] as $etape) $html .= '<li>'.esc_html($etape).'</li>'; return $html.'</ol>';
}
function eco_defis_carte( $defi, $vedette = false, $personnalise = false ) {
    $html = '<article class="'.($vedette?'eco-defi-vedette':'eco-defi-carte').'">' . eco_defis_photo($defi,$vedette,$personnalise);
    if($vedette) $html .= '<div class="eco-defi-details">';
    $html .= eco_defis_badges($defi,$vedette).'<'.($vedette?'h2':'h3').'>'.esc_html($defi['title']).'</'.($vedette?'h2':'h3').'><p>'.esc_html($defi['description']).'</p>';
    if($vedette) {
      $html .= '<strong>Ce qui t’attend</strong>'.eco_defis_etapes($defi).'<div class="eco-defi-actions"><button class="wp-element-button" disabled>Commencer ce défi</button><details><summary class="wp-element-button eco-defi-contour">Voir le détail</summary><p><strong>Défi réussi quand :</strong> '.esc_html($defi['goal']).'</p><p>Récompense prévue : 10 points.</p></details></div></div>';
    } else {
      $html .= '<details><summary>Voir ce défi →</summary>'.eco_defis_etapes($defi).'<p><strong>Défi réussi quand :</strong> '.esc_html($defi['goal']).'</p></details>';
    }
    return $html.'</article>';
}
function eco_defis_render() {
    $cat = isset($_GET['categorie']) && is_string($_GET['categorie']) ? sanitize_key(wp_unslash($_GET['categorie'])) : 'tous';
    $categories = array('tous'=>'Tous les défis','deplacements'=>'Déplacements','alimentation'=>'Alimentation');
    if(!isset($categories[$cat])) $cat='tous';
    $answers = eco_coach_has_member() ? eco_bilan_reponses_enregistrees() : array();
    $personal = eco_defis_reponses_valides($answers);
    $catalogue = eco_defis_catalogue(); $order = array('vegetal','portions','bouger','proteines');
    if($cat!=='tous') $order = array_values(array_filter($order,function($id) use($catalogue,$cat){return $catalogue[$id]['category']===$cat;}));
    $top = array_shift($order);
    $base = eco_url_page('defis');
    $retour = get_stylesheet_directory_uri().'/assets/img/impact/retour.svg';
    $html = '<div id="eco-coach-parcours" class="eco-impact eco-defis"><div class="eco-impact-introduction eco-motif has-fond-background-color has-background">'.eco_render_motif().'<div class="eco-contenu-large"><section class="wp-block-group eco-surface eco-defis-encadre has-surface-background-color has-background" aria-labelledby="eco-defis-titre"><header class="eco-defis-entete"><h1 id="eco-defis-titre">Choisir un défi</h1><button class="wp-element-button eco-defi-contour" disabled>Voir mes défis en cours</button><a class="wp-element-button eco-defi-contour eco-defi-retour" aria-label="Retour aux conseils" href="'.esc_url(eco_url_page('conseils')).'"><img src="'.esc_url($retour).'" alt=""></a></header><p class="eco-defis-intro">Une action concrète, une durée claire et des étapes faciles à suivre.</p><nav class="eco-defis-filtres" aria-label="Filtrer les défis">';
    foreach($categories as $key=>$label) $html .= '<a class="wp-element-button" href="'.esc_url($key==='tous'?$base:add_query_arg('categorie',$key,$base)).'"'.($cat===$key?' aria-current="page"':'').'>'.esc_html($label).'</a>';
    $html .= '</nav><hr class="eco-defis-separateur">';
    $html .= eco_defis_carte($catalogue[$top],true,false);
    if (!empty($order)) {
        $html .= '<hr class="eco-defis-separateur"><h2 class="eco-defis-liste-titre">Autres défis à découvrir</h2><div class="eco-defis-grille">';
        foreach($order as $id) $html .= eco_defis_carte($catalogue[$id]);
        $html .= '</div>';
    }
    $html .= '<p class="eco-defis-note">Le suivi des défis et l’ajout des points seront activés prochainement.</p></section></div></div>';
    return $html.eco_coach_render_contact().'</div>';
}
add_shortcode('eco_choisir_defi','eco_defis_render');
add_action('init',function(){register_block_pattern('eco-citoyen/choisir-defi',array('title'=>'Éco-citoyen — Choisir un défi','categories'=>array('featured'),'content'=>'<!-- wp:shortcode -->[eco_choisir_defi]<!-- /wp:shortcode -->'));},31);
add_action('template_redirect',function(){if(is_page('defis'))nocache_headers();});


// Défis : le contenu éditorial est constitué de blocs Gutenberg. Seules les actions dynamiques sont traitées ici.
// Compatibilité avec les anciennes compositions : la frise a été retirée.
add_shortcode( 'eco_defis_frise', '__return_empty_string' );
add_filter( 'render_block', function ( $html, $block ) {
    if ( is_admin() || ! is_page( array( 'defis', 'detail-du-defi', 'mes-defis-en-cours', 'progres', 'historique-des-defis', 'compte' ) ) ) { return $html; }
    $classes = preg_split( '/\s+/', $block['attrs']['className'] ?? '' );
    if ( is_page( 'detail-du-defi' ) && in_array( 'eco-detail-defi', $classes, true ) ) {
        $ids = array( 'vegetal', 'portions', 'bouger', 'proteines' );
        $selected = isset( $_GET['defi'] ) && is_string( $_GET['defi'] ) ? sanitize_key( wp_unslash( $_GET['defi'] ) ) : 'vegetal';
        if ( ! in_array( $selected, $ids, true ) ) { $selected = 'vegetal'; }
        if ( ! in_array( 'eco-detail-defi-' . $selected, $classes, true ) ) { return ''; }
    }
    if ( 'core/paragraph' === ($block['blockName'] ?? '') && strpos($html,'Le suivi des défis et l’ajout des points seront activés prochainement.')!==false ) return str_replace('Le suivi des défis et l’ajout des points seront activés prochainement.','Chaque défi terminé te rapporte 10 points.',$html);
    if ( 'core/button' === ( $block['blockName'] ?? '' ) ) {
        $tag = new WP_HTML_Tag_Processor( $html );
        if ( $tag->next_tag( 'a' ) ) {
            if ( in_array( 'eco-defis-inactif', $classes, true ) ) {
                if ( strpos($html,'Commencer ce défi') !== false ) {
                    $key = is_page('detail-du-defi') && isset($_GET['defi']) && is_string($_GET['defi']) ? sanitize_key(wp_unslash($_GET['defi'])) : 'vegetal';
                    if (!in_array($key,eco_defis_ids_actifs(),true)) $key='vegetal';
                    return eco_defis_bouton_demarrer($key);
                }
                if (strpos($html,'Voir mes défis en cours')!==false) {
                    $tag->set_attribute('href',home_url('/mes-defis-en-cours/'));
                    $tag->remove_attribute('aria-disabled'); $tag->remove_attribute('role');
                    return str_replace('eco-defis-inactif','eco-defis-suivi-lien',$tag->get_updated_html());
                }
                $tag->set_attribute('aria-disabled','true'); $tag->set_attribute('role','button');
            }
            if ( in_array( 'eco-defis-detail-lien', $classes, true ) ) { $tag->add_class( 'eco-defi-contour' ); }
            if ( in_array( 'eco-defis-retour', $classes, true ) ) {
                $tag->add_class( 'eco-defi-contour' );
                $tag->add_class( 'eco-defi-retour' );
                $tag->set_attribute( 'aria-label', is_page('historique-des-defis') ? 'Retour à mes progrès' : (is_page('progres') ? 'Retour aux défis en cours' : (is_page( array('detail-du-defi','mes-defis-en-cours') ) ? 'Retour aux défis' : 'Retour aux conseils')) );
                $icon = '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/img/impact/retour.svg' ) . '" alt="">';
                return preg_replace_callback( '/(<a\b[^>]*>).*?(<\/a>)/s', function ( $match ) use ( $icon ) { return $match[1] . $icon . $match[2]; }, $tag->get_updated_html(), 1 );
            }
        }
        return $tag->get_updated_html();
    }
    return $html;
}, 15, 2 );
add_action( 'wp_enqueue_scripts', function () {
    if ( ! is_page( array( 'defis', 'detail-du-defi', 'mes-defis-en-cours', 'progres', 'historique-des-defis', 'compte' ) ) ) { return; }
    wp_add_inline_style( 'eco-card', '.eco-defis-lien-simple .wp-block-button__link{background:transparent;color:var(--wp--preset--color--principale);padding:0;border:0;text-align:start}.eco-defis-lien-simple .wp-block-button__link:hover{text-decoration:underline}.eco-detail-defi .eco-defi-photo-cadre{min-height:0}.eco-detail-defi .eco-defi-details .wp-block-buttons{align-self:start}.eco-defi-actions .wp-block-buttons .wp-block-button,.eco-defi-actions .wp-block-buttons .wp-block-button__link{width:100%}.eco-defi-details .eco-defi-detail-ouverture>summary{display:block;list-style:none;padding:var(--wp--preset--spacing--sm) var(--wp--preset--spacing--md);border:var(--wp--custom--bordure--fine) solid var(--wp--preset--color--texte);border-radius:var(--wp--custom--rayon--sm);color:var(--wp--preset--color--texte)}.eco-defi-details .eco-defi-detail-ouverture>summary::-webkit-details-marker{display:none}.eco-defi-details .eco-defi-detail-ouverture>summary::marker{content:""}.eco-card .eco-defi-badge{font-size:var(--wp--preset--font-size--petite)}.eco-defis-grille>.eco-card{padding:var(--wp--preset--spacing--lg)}.eco-defis-grille>.eco-card+.eco-card{border:0}.eco-defi-vedette .eco-defi-photo-cadre{align-self:stretch;width:100%;max-width:100%;min-width:0;min-height:0;aspect-ratio:auto}.eco-defi-vedette .eco-defi-details{min-width:0}.eco-defis-encadre.is-layout-flow>*,.eco-defi-vedette.is-layout-flow>*,.eco-defi-details.is-layout-flow>*,.eco-defis-grille.is-layout-flow>*,.eco-defi-carte.is-layout-flow>*,.eco-defi-badges.is-layout-flow>*,.eco-defi-actions.is-layout-flow>*,.eco-defis-entete.is-layout-flow>*{margin-block-start:0;margin-block-end:0}@media(max-width:47.99rem){.eco-defi-vedette .eco-defi-photo-cadre{aspect-ratio:var(--wp--custom--defis--ratio-photo)}}.eco-defis-encadre .wp-block-separator{width:100%;max-width:none}.eco-defis-encadre .wp-block-buttons{margin:0}' );
}, 30 );

add_action( 'template_redirect', function () { if ( is_page( 'detail-du-defi' ) ) { nocache_headers(); } } );

// Mes défis en cours : données privées, enregistrées dans la progression du membre.
function eco_defis_ids_actifs() { return array('vegetal','portions','bouger','proteines'); }
function eco_defis_membre_progression( $id ) {
    global $wpdb;
    if ( ! $id || ! function_exists('eco_membre_table') ) { return array(); }
    $raw = $wpdb->get_var($wpdb->prepare('SELECT progression FROM '.eco_membre_table().' WHERE id=%d', $id));
    $data = json_decode((string) $raw, true);
    return is_array($data) ? $data : array();
}
function eco_defis_nonce_action( $key ) {
    return 'eco_defi_start_'.$key.'_'.hash('sha256', eco_membre_cookie_read('__Host-eco_session'));
}
function eco_defis_demarrer( $id, $key ) {
    global $wpdb;
    if (!$id || !in_array($key,eco_defis_ids_actifs(),true)) return false;
    $table = eco_membre_table();
    for ($i=0; $i<3; $i++) {
        $row = $wpdb->get_row($wpdb->prepare("SELECT progression FROM $table WHERE id=%d", $id));
        if (!$row) return false;
        $raw = $row->progression;
        $data = $raw === null || $raw === '' ? array() : json_decode($raw,true);
        if (!is_array($data)) return false;
        if (isset($data['defis'][$key])) return true;
        if (isset($data['defis']) && !is_array($data['defis'])) return false;
        $data['defis'][$key] = array('statut'=>'en_cours','debut'=>current_time('mysql',true),'etapes'=>array());
        $data['statistiques']=eco_defis_statistiques($data);
        $json = wp_json_encode($data);
        $sql = $raw === null ? $wpdb->prepare("UPDATE $table SET progression=%s WHERE id=%d AND progression IS NULL", $json,$id) : $wpdb->prepare("UPDATE $table SET progression=%s WHERE id=%d AND BINARY progression=%s", $json,$id,$raw);
        $resultat = $wpdb->query($sql);
        if ($resultat===1) return true;
        if ($resultat===false) return false;
    }
    return false;
}
add_action('template_redirect',function(){
    if (!is_page('mes-defis-en-cours')) return;
    nocache_headers();
    if (($_SERVER['REQUEST_METHOD']??'')!=='POST' || !isset($_POST['eco_defi_start'])) return;
    $id = function_exists('eco_membre_current_id') ? eco_membre_current_id() : 0;
    if (!$id) { wp_safe_redirect(add_query_arg('redirect_to',home_url('/mes-defis-en-cours/'),home_url('/connexion/'))); exit; }
    $key = is_string($_POST['eco_defi_start']) ? sanitize_key(wp_unslash($_POST['eco_defi_start'])) : '';
    $nonce = isset($_POST['eco_defi_nonce']) && is_string($_POST['eco_defi_nonce']) ? sanitize_text_field(wp_unslash($_POST['eco_defi_nonce'])) : '';
    if (!in_array($key,eco_defis_ids_actifs(),true) || !wp_verify_nonce($nonce,eco_defis_nonce_action($key))) wp_die('Session expirée ou défi invalide.', '', array('response'=>403));
    if (!eco_defis_demarrer($id,$key)) wp_die('Le défi n’a pas pu être enregistré. Réessaie dans un instant.', '', array('response'=>500));
    wp_safe_redirect(home_url('/mes-defis-en-cours/')); exit;
});
function eco_defis_bouton_demarrer( $key ) {
    $page = home_url('/mes-defis-en-cours/');
    $id = function_exists('eco_membre_current_id') ? eco_membre_current_id() : 0;
    $class = 'wp-block-button__link wp-element-button';
    if (!$id) {
        $detail = add_query_arg('defi',$key,home_url('/detail-du-defi/'));
        return '<div class="wp-block-button"><a class="'.$class.'" href="'.esc_url(add_query_arg('redirect_to',$detail,home_url('/connexion/'))).'">Commencer ce défi</a></div>';
    }
    $data=eco_defis_membre_progression($id);
    if (($data['defis'][$key]['statut']??'')==='termine') return '<div class="wp-block-button"><button type="button" class="'.$class.'" disabled>Défi terminé</button></div>';
    if (isset($data['defis'][$key])) return '<div class="wp-block-button"><a class="'.$class.'" href="'.esc_url($page).'">Voir mon défi en cours</a></div>';
    return '<div class="wp-block-button"><form class="eco-defi-demarrage" method="post" action="'.esc_url($page).'"><input type="hidden" name="eco_defi_start" value="'.esc_attr($key).'"><input type="hidden" name="eco_defi_nonce" value="'.esc_attr(wp_create_nonce(eco_defis_nonce_action($key))).'"><button type="submit" class="'.$class.'">Commencer ce défi</button></form></div>';
}
function eco_defis_etapes_enregistrees($record,$total) {
    $saved=(array)($record['etapes']??array());
    return array_values(array_filter(range(0,$total-1),function($i) use($saved){return in_array($i,$saved,true);}));
}
// Les statistiques sont dérivées des défis du membre et conservées dans progression.
function eco_defis_statistiques($data) {
    $stats=array('defis_termines'=>0,'etapes_realisees'=>0,'points_defis'=>0,'defis_en_cours'=>0);
    $catalogue=eco_defis_catalogue();
    foreach(eco_defis_ids_actifs() as $key){
        $record=$data['defis'][$key]??null;
        if(!is_array($record)) continue;
        $total=count($catalogue[$key]['steps']);
        $done=count(eco_defis_etapes_enregistrees($record,$total));
        $statut=$record['statut']??'';
        if($statut==='termine'&&$done===$total){$stats['defis_termines']++;$stats['points_defis']+=10;}
        elseif($statut==='en_cours'){$stats['defis_en_cours']++;}
        else continue;
        $stats['etapes_realisees']+=$done;
    }
    return $stats;
}
function eco_defis_stats_membre($id=0){
    if(!$id && function_exists('eco_membre_current_id'))$id=eco_membre_current_id();
    return eco_defis_statistiques(eco_defis_membre_progression($id));
}
function eco_defis_points_membre($id=0){return eco_defis_stats_membre($id)['points_defis'];}
function eco_defis_score_actuel($score_initial,$id=0){return min(100,max(0,(int)$score_initial)+eco_defis_points_membre($id));}
// Transition atomique : une seule récompense de 10 points par défi, même en cas de requêtes concurrentes.
function eco_defis_enregistrer_etapes($id,$key,$etapes) {
    global $wpdb;
    if (!$id || !in_array($key,eco_defis_ids_actifs(),true)) return false;
    $catalogue=eco_defis_catalogue();$total=count($catalogue[$key]['steps']);
    $etapes=eco_defis_etapes_enregistrees(array('etapes'=>$etapes),$total);
    $table=eco_membre_table();
    for($i=0;$i<5;$i++){
        $raw=$wpdb->get_var($wpdb->prepare("SELECT progression FROM $table WHERE id=%d",$id));
        $data=json_decode((string)$raw,true);
        if(!is_array($data)||!is_array($data['defis'][$key]??null)) return false;
        $record=$data['defis'][$key];$statut=$record['statut']??'';
        if($statut==='termine')return array('termine'=>true,'count'=>$total,'total'=>$total,'stats'=>eco_defis_statistiques($data));
        if($statut!=='en_cours')return false;
        $record['etapes']=$etapes;
        $termine=count($etapes)===$total;
        if($termine){$record['statut']='termine';$record['fin']=current_time('mysql',true);$record['points']=10;}
        $data['defis'][$key]=$record;
        $stats=eco_defis_statistiques($data);$data['statistiques']=$stats;
        $json=wp_json_encode($data);
        $reponse=array('termine'=>$termine,'count'=>count($etapes),'total'=>$total,'stats'=>$stats);
        if($json===$raw)return $reponse;
        $result=$wpdb->query($wpdb->prepare("UPDATE $table SET progression=%s WHERE id=%d AND BINARY progression=%s",$json,$id,$raw));
        if($result===1)return $reponse;
        if($result===false)return false;
    }
    return false;
}
add_action('template_redirect',function(){
    if(!is_page('mes-defis-en-cours')||($_SERVER['REQUEST_METHOD']??'')!=='POST'||!isset($_POST['eco_defi_check'])) return;
    nocache_headers();
    $async=isset($_POST['eco_defi_async']);
    $id=function_exists('eco_membre_current_id')?eco_membre_current_id():0;
    $key=is_string($_POST['eco_defi_check'])?sanitize_key(wp_unslash($_POST['eco_defi_check'])):'';
    $nonce=isset($_POST['eco_defi_nonce'])&&is_string($_POST['eco_defi_nonce'])?sanitize_text_field(wp_unslash($_POST['eco_defi_nonce'])):'';
    if(!$id||!in_array($key,eco_defis_ids_actifs(),true)||!wp_verify_nonce($nonce,eco_defis_nonce_action($key).'_check')){
        if($async) wp_send_json_error(array('message'=>'Session expirée. Recharge la page.'),403);
        wp_die('Session expirée ou défi invalide.','',array('response'=>403));
    }
    $defis=eco_defis_catalogue(); $total=count($defis[$key]['steps']);
    $submitted=isset($_POST['eco_etapes'])&&is_array($_POST['eco_etapes'])?wp_unslash($_POST['eco_etapes']):array();
    $steps=array_values(array_filter(range(0,$total-1),function($i) use($submitted){return in_array((string)$i,$submitted,true);}));
    $resultat=eco_defis_enregistrer_etapes($id,$key,$steps);
    if($resultat===false){
        if($async) wp_send_json_error(array('message'=>'Impossible d’enregistrer. Réessaie.'),500);
        wp_die('Impossible d’enregistrer tes étapes. Réessaie.','',array('response'=>500));
    }
    if($async) wp_send_json_success($resultat);
    wp_safe_redirect($resultat['termine']?home_url('/mes-defis-en-cours/?termine=1'):home_url('/mes-defis-en-cours/#eco-suivi-'.$key));exit;
},1);
function eco_defis_checklist($key,$defi,$record,$preview=false){
    $total=count($defi['steps']);$saved=eco_defis_etapes_enregistrees($record,$total);$count=count($saved);
    $html='<div class="eco-defi-progress"><p class="eco-defi-progress-texte">'.esc_html($count.' / '.$total.' étapes validées').'</p><progress max="'.esc_attr($total).'" value="'.esc_attr($count).'" aria-label="Progression du défi"></progress></div><hr class="eco-defis-separateur"><form class="eco-defi-checklist" method="post" action="'.esc_url(home_url('/mes-defis-en-cours/')).'"'.($preview?' data-preview="1"':'').'><input type="hidden" name="eco_defi_check" value="'.esc_attr($key).'">';
    if(!$preview)$html.='<input type="hidden" name="eco_defi_nonce" value="'.esc_attr(wp_create_nonce(eco_defis_nonce_action($key).'_check')).'">';
    $html.='<fieldset><legend>Les étapes de mon défi</legend>';
    foreach($defi['steps'] as $i=>$step){$html.='<label class="eco-defi-check"><input type="checkbox" name="eco_etapes[]" value="'.esc_attr($i).'"'.checked(in_array($i,$saved,true),true,false).'><span>'.esc_html($step).'</span></label>';}
    return $html.'</fieldset><button type="submit" class="wp-element-button eco-defi-save"'.($preview?' hidden':'').'>Enregistrer mes étapes</button><p class="eco-defi-save-status" role="status" aria-live="polite"></p></form>';
}
add_shortcode('eco_defis_en_cours',function(){
    $id=function_exists('eco_membre_current_id')?eco_membre_current_id():0;
    $preview=current_user_can('edit_posts')&&isset($_GET['apercu'])&&$_GET['apercu']==='1';
    if(!$id&&!$preview)return '<div class="eco-defis-vide"><h2>Connecte-toi pour retrouver tes défis</h2><p>Tes défis en cours sont enregistrés dans ton compte personnel.</p><a class="wp-element-button" href="'.esc_url(add_query_arg('redirect_to',home_url('/mes-defis-en-cours/'),home_url('/connexion/'))).'">Me connecter</a></div>';
    $data=$preview?array('defis'=>array('bouger'=>array('statut'=>'en_cours','etapes'=>array(0,1)),'proteines'=>array('statut'=>'en_cours','etapes'=>array(0)))):eco_defis_membre_progression($id);
    $defis=eco_defis_catalogue();$photos=array('vegetal'=>1079,'portions'=>1078,'bouger'=>1080,'proteines'=>1077);$html='';
    foreach(eco_defis_ids_actifs() as $key){
        $record=$data['defis'][$key]??null;
        if(!is_array($record)||($record['statut']??'')!=='en_cours') continue;
        $defi=$defis[$key];
        $html.='<article class="eco-defi-suivi-carte" id="eco-suivi-'.esc_attr($key).'"><figure class="eco-defi-photo-cadre">'.wp_get_attachment_image($photos[$key],'large',false,array('class'=>'eco-defi-photo','alt'=>$defi['photo_alt']??'')).'</figure><div class="eco-defi-suivi-meta"><span class="eco-defi-badge">En cours</span><span>Durée : '.esc_html($defi['duration']).'</span></div><h2>'.esc_html($defi['title']).'</h2><p class="eco-defi-suivi-description">'.esc_html($defi['description']).'</p>'.eco_defis_checklist($key,$defi,$record,$preview).'</article>';
    }
    $message=(!$preview&&isset($_GET['termine'])&&eco_defis_stats_membre($id)['defis_termines']>0)?'<p class="eco-defi-reussi" role="status">Bravo ! Défi terminé : +10 points gagnés.</p>':'';
    if(!$html)return $message.'<div class="eco-defis-vide"><h2>Aucun défi en cours</h2><p>'.( $id && eco_defis_stats_membre( $id )['defis_termines'] > 0 ? 'Choisis ton prochain défi et continue à améliorer ton score.' : 'Choisis un premier défi et commence à améliorer ton score.' ).'</p><a class="wp-element-button" href="'.esc_url(home_url('/defis/')).'">Découvrir les défis</a></div>';
    return $message.($preview?'<p class="eco-defis-note">Aperçu de la maquette : exemples non enregistrés.</p>':'').'<div class="eco-defis-suivi"><div class="eco-defis-suivi-grille">'.$html.'</div></div>';
});
add_action('wp_footer',function(){if(!is_page('mes-defis-en-cours'))return; ?>
<script>
(function(){document.querySelectorAll('.eco-defi-checklist').forEach(function(form){
    const card=form.closest('.eco-defi-suivi-carte'),bar=card.querySelector('progress'),txt=card.querySelector('.eco-defi-progress-texte'),status=form.querySelector('.eco-defi-save-status'),save=form.querySelector('.eco-defi-save');
    let pending=false,queued=false,completed=false;
    save.hidden=bar.value!==bar.max;
    function update(){const n=form.querySelectorAll('input[type=checkbox]:checked').length;bar.value=n;txt.textContent=n+' / '+bar.max+' étapes validées';}
    async function persist(){
        if(form.dataset.preview){status.textContent=bar.value===bar.max?'Aperçu : défi terminé, +10 points simulés.':'';return;}
        if(completed)return;
        if(pending){queued=true;return;}pending=true;queued=false;status.textContent='Enregistrement…';save.hidden=true;
        const body=new FormData(form);body.append('eco_defi_async','1');
        try{const response=await fetch(form.action,{method:'POST',body:body,credentials:'same-origin'});const json=await response.json();if(!response.ok||!json.success)throw Error('save');if(json.data.termine){completed=true;queued=false;form.querySelectorAll('input[type=checkbox]').forEach(function(input){input.checked=true;input.disabled=true;});update();const badge=card.querySelector('.eco-defi-suivi-meta .eco-defi-badge');if(badge)badge.textContent='Terminé';status.textContent='Bravo ! Défi terminé : +10 points gagnés.';status.classList.add('eco-defi-reussi');}else{status.textContent='Étapes enregistrées.';}}
        catch(e){status.textContent='Impossible d’enregistrer. Réessaie.';save.hidden=false;}
        finally{pending=false;if(queued)persist();}
    }
    form.addEventListener('change',function(e){if(e.target.type==='checkbox'){update();persist();}});
    form.addEventListener('submit',function(e){e.preventDefault();update();persist();});
});})();
</script>
<?php });
add_action('wp_enqueue_scripts',function(){if(!is_page('mes-defis-en-cours'))return;wp_add_inline_style('eco-card', '
.eco-defis-suivi-grille{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:var(--wp--preset--spacing--lg) 0}.eco-defi-suivi-carte{display:flex;flex-direction:column;gap:var(--wp--preset--spacing--sm);min-width:0;padding-inline:var(--wp--preset--spacing--lg)}.eco-defi-suivi-carte:nth-child(odd){padding-inline-start:0}.eco-defi-suivi-carte:nth-child(even){padding-inline-end:0;border-inline-start:1px solid var(--wp--preset--color--fond)}.eco-defi-suivi-carte:nth-child(n+3){border-top:1px solid var(--wp--preset--color--fond);padding-top:var(--wp--preset--spacing--lg)}.eco-defi-suivi-carte:only-child{padding-inline-end:0;grid-column:1/-1;max-width:100%}.eco-defi-suivi-carte>*{margin:0}.eco-defi-suivi-carte .eco-defi-photo-cadre{width:100%;height:160px;min-height:0;aspect-ratio:auto;overflow:hidden}.eco-defi-suivi-carte .eco-defi-photo{height:100%;width:100%;object-fit:cover}.eco-defi-suivi-meta{display:flex;justify-content:space-between;align-items:center;font-size:var(--wp--preset--font-size--petite)}.eco-defi-suivi-carte h2{font-size:var(--wp--preset--font-size--moyenne,1.25rem);margin-block:var(--wp--preset--spacing--xs,4px)}.eco-defi-progress{display:grid;gap:6px;margin-top:var(--wp--preset--spacing--sm)}.eco-defi-progress p{margin:0;font-size:var(--wp--preset--font-size--petite)}.eco-defi-progress progress{width:100%;height:8px;appearance:none;border:0;border-radius:20px;overflow:hidden;background:var(--wp--preset--color--fond);color:var(--wp--preset--color--principale)}.eco-defi-progress progress::-webkit-progress-bar{background:var(--wp--preset--color--fond)}.eco-defi-progress progress::-webkit-progress-value{background:var(--wp--preset--color--principale);border-radius:20px}.eco-defi-progress progress::-moz-progress-bar{background:var(--wp--preset--color--principale);border-radius:20px}.eco-defi-checklist fieldset{margin:0;padding:0;border:0;min-width:0;display:grid;gap:var(--wp--preset--spacing--sm)}.eco-defi-checklist legend{font-weight:700;margin-bottom:var(--wp--preset--spacing--sm)}.eco-defi-check{display:flex;align-items:flex-start;gap:8px;cursor:pointer}.eco-defi-check input{appearance:none;display:grid;place-content:center;flex:0 0 23px;width:23px;height:23px;margin:0;border:1px solid var(--wp--preset--color--texte);border-radius:4px;background:var(--wp--preset--color--surface);cursor:pointer}.eco-defi-check input:checked{background:var(--wp--preset--color--fond);border-color:var(--wp--preset--color--principale)}.eco-defi-check input:checked:after{content:"";width:11px;height:6px;border-left:2px solid var(--wp--preset--color--principale);border-bottom:2px solid var(--wp--preset--color--principale);transform:rotate(-45deg) translateY(-1px)}.eco-defi-check input:focus-visible{outline:2px solid var(--wp--preset--color--principale);outline-offset:3px}.eco-defi-save-status{font-size:var(--wp--preset--font-size--petite);margin:8px 0 0;min-height:1em}.eco-defi-save[hidden]{display:none!important}.eco-defi-suivi-carte .eco-defis-separateur{width:100%}.eco-suivi-conseils{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0}.eco-suivi-conseils p{display:flex;align-items:center;gap:12px;margin:0;padding-inline:var(--wp--preset--spacing--md)}.eco-suivi-conseils p:first-child{padding-inline-start:0}.eco-suivi-conseils p+p{border-inline-start:1px solid var(--wp--preset--color--fond)}.eco-suivi-conseils strong{display:grid;place-items:center;flex:0 0 38px;height:38px;border-radius:50%;background:var(--wp--preset--color--fond);color:var(--wp--preset--color--principale);font-size:1.2rem}@media(max-width:1023px){.eco-defis-suivi-grille,.eco-suivi-conseils{grid-template-columns:1fr}.eco-defi-suivi-carte:nth-child(n){border-inline:0;padding-inline:0}.eco-defi-suivi-carte:nth-child(n+2){border-top:1px solid var(--wp--preset--color--fond);padding-top:var(--wp--preset--spacing--lg)}.eco-suivi-conseils p:nth-child(n){padding:8px 0;border-inline:0}.eco-suivi-conseils p+p{border-top:1px solid var(--wp--preset--color--fond)}}');},32);
add_action('wp_enqueue_scripts',function(){
    if (is_page(array('defis','detail-du-defi','mes-defis-en-cours'))) wp_add_inline_style('eco-card','.eco-defi-demarrage{margin:0}.eco-defi-demarrage button{cursor:pointer;width:100%}.eco-defis-suivi{display:grid;gap:var(--wp--preset--spacing--lg)}.eco-defis-vide{display:grid;justify-items:start;gap:var(--wp--preset--spacing--sm);padding-block:var(--wp--preset--spacing--lg)}.eco-defis-vide>*{margin:0}.eco-defi-en-cours .eco-defi-photo-cadre{min-height:0}');
},31);

add_action('wp_enqueue_scripts',function(){if(is_page('mes-defis-en-cours'))wp_add_inline_style('eco-card','.entry-content>.eco-defis.alignfull{width:100%;max-width:100%!important;margin-inline:0!important}.eco-defis-encadre .eco-defis-retour .wp-block-button__link{display:grid;place-items:center;min-width:0;width:48px;height:48px;padding:0!important}.eco-defis-encadre>h2{font-size:var(--wp--preset--font-size--moyenne,1.25rem)}.eco-defis-encadre>.wp-block-buttons{gap:var(--wp--preset--spacing--sm)}.eco-defis-encadre>.wp-block-buttons .wp-block-button__link{min-width:220px;text-align:center}@media(max-width:1023px){.eco-defis-encadre>.wp-block-buttons .wp-block-button{width:100%}.eco-defis-encadre>.wp-block-buttons .wp-block-button__link{min-width:0;width:100%}}');},33);

add_action('wp_enqueue_scripts',function(){if(is_page('mes-defis-en-cours'))wp_add_inline_style('eco-card','.eco-defi-reussi{color:var(--wp--preset--color--principale);background:var(--wp--preset--color--fond);padding:var(--wp--preset--spacing--sm);border-radius:var(--wp--custom--rayon--sm);font-weight:600}.eco-defi-check input:disabled{cursor:default;opacity:1}');},34);

// Mes progrès : lecture exclusive des données du membre courant ; aucune écriture.
function eco_progres_contexte(){
    static $ctx=null;
    if($ctx!==null)return $ctx;
    $preview=current_user_can('edit_posts')&&isset($_GET['apercu'])&&$_GET['apercu']==='1';
    $id=function_exists('eco_membre_current_id')?eco_membre_current_id():0;
    if($preview){
        $data=array('defis'=>array(
            'vegetal'=>array('statut'=>'termine','etapes'=>array(0,1,2),'fin'=>'2026-12-10 12:00:00'),
            'portions'=>array('statut'=>'termine','etapes'=>array(0,1,2),'fin'=>'2026-12-07 12:00:00'),
            'bouger'=>array('statut'=>'en_cours','etapes'=>array(0,1)),
            'proteines'=>array('statut'=>'en_cours','etapes'=>array(0))));
        $bilan=array('score'=>50);
    }else{
        $data=$id?eco_defis_membre_progression($id):array();
        $bilan=$id&&function_exists('eco_membre_bilan')?eco_membre_bilan():null;
    }
    $stats=eco_defis_statistiques($data);$has_bilan=is_array($bilan)&&isset($bilan['score']);
    $score=$has_bilan||$stats['points_defis']>0?min(100,max(0,(int)($bilan['score']??0))+$stats['points_defis']):null;
    $ctx=array('preview'=>$preview,'id'=>$id,'data'=>$data,'stats'=>$stats,'score'=>$score,'bilan'=>$has_bilan);
    return $ctx;
}
function eco_progres_defis_par_statut($statut,$ctx){
    $list=array();$catalogue=eco_defis_catalogue();
    foreach(eco_defis_ids_actifs() as $key){
        $r=$ctx['data']['defis'][$key]??null;
        if(!is_array($r)||($r['statut']??'')!==$statut)continue;
        $list[$key]=array('record'=>$r,'defi'=>$catalogue[$key]);
    }
    if($statut==='termine')uasort($list,function($a,$b){return strcmp($b['record']['fin']??'',$a['record']['fin']??'');});
    return $list;
}
function eco_progres_date($record){
    $date=$record['fin']??'';$ts=$date?strtotime($date.' UTC'):false;
    return $ts?wp_date('j F Y',$ts):'Date non renseignée';
}
function eco_progres_lien($slug,$ctx){
    $url=home_url('/'.$slug.'/');
    return $ctx['preview']&&in_array($slug,array('progres','historique-des-defis','mes-defis-en-cours'),true)?add_query_arg('apercu','1',$url):$url;
}
add_shortcode('eco_progres_stat',function($atts){
    $ctx=eco_progres_contexte();if(!$ctx['id']&&!$ctx['preview'])return '';
    $a=shortcode_atts(array('cle'=>''),$atts);$k=$a['cle'];
    if($k==='score')return '<strong class="eco-progres-chiffre">'.esc_html($ctx['score']===null?'—':$ctx['score'].'/100').'</strong>';
    if(!in_array($k,array('defis_termines','defis_en_cours','etapes_realisees'),true))return '';
    return '<strong class="eco-progres-chiffre">'.esc_html($ctx['stats'][$k]).'</strong>';
});
add_shortcode('eco_progres_liste',function($atts){
    $ctx=eco_progres_contexte();if(!$ctx['id']&&!$ctx['preview'])return '';
    $a=shortcode_atts(array('statut'=>'en_cours'),$atts);$status=$a['statut']==='termine'?'termine':'en_cours';
    $list=eco_progres_defis_par_statut($status,$ctx);$html='';$photos=array('vegetal'=>1079,'portions'=>1078,'bouger'=>1080,'proteines'=>1077);
    if(!$list)return '<p class="eco-progres-vide">'.($status==='en_cours'?'Tu n’as aucun défi en cours.':'Tu n’as pas encore terminé de défi.').'</p>';
    if($status==='termine')$list=array_slice($list,0,3,true);
    foreach($list as $key=>$row){
        $d=$row['defi'];$r=$row['record'];$total=count($d['steps']);$done=count(eco_defis_etapes_enregistrees($r,$total));
        if($status==='en_cours'){
            $bars='';for($i=0;$i<$total;$i++)$bars.='<span'.($i<$done?' class="is-valide"':'').'></span>';
            $html.='<li class="eco-progres-ligne eco-progres-actif"><a class="eco-progres-defi-lien" href="'.esc_url(eco_progres_lien('mes-defis-en-cours',$ctx).'#eco-suivi-'.$key).'">'.wp_get_attachment_image($photos[$key],'thumbnail',false,array('class'=>'eco-progres-miniature','alt'=>'')).'<div class="eco-progres-ligne-contenu"><div class="eco-progres-ligne-titre"><strong>'.esc_html($d['title']).'</strong><span>'.esc_html($done.' / '.$total.' étapes').'</span></div><div class="eco-progres-segments" role="img" aria-label="'.esc_attr($done.' étapes validées sur '.$total).'">'.$bars.'</div></div></a></li>';
        }else{
            $html.='<li class="eco-progres-ligne eco-progres-termine"><strong>'.esc_html($d['title']).'</strong><div><span class="eco-progres-date">'.esc_html(eco_progres_date($r)).'</span><span class="eco-defi-badge">Terminé</span></div></li>';
        }
    }
    return '<ul class="eco-progres-liste">'.$html.'</ul>';
});
add_shortcode('eco_progres_reussites',function(){
    $ctx=eco_progres_contexte();if(!$ctx['id']&&!$ctx['preview'])return '';
    $n=$ctx['stats']['defis_termines'];$max=count(eco_defis_ids_actifs());
    $badges=array(array('Bilan réalisé','impact',$ctx['bilan'],0),array('Premier défi terminé','defis',$n>=1,max(0,1-$n)),array('3 défis terminés','check',$n>=3,max(0,3-$n)),array($max.' défis terminés','progres',$n>=$max,max(0,$max-$n)));
    $html='<ul class="eco-progres-badges">';
    foreach($badges as $b){list($label,$icon,$got,$remaining)=$b;$detail=$got?'Obtenu':($icon==='impact'?'Bilan à réaliser':'Encore '.$remaining.' défi'.($remaining>1?'s':''));
        $html.='<li class="eco-progres-reussite'.($got?' is-obtenu':'').'"><span class="eco-progres-pastille eco-progres-pastille--'.esc_attr($icon).'" aria-hidden="true"></span><strong>'.esc_html($label).'</strong><span>'.esc_html($detail).'</span></li>';}
    return $html.'</ul>';
});
add_shortcode('eco_progres_historique',function(){
    $ctx=eco_progres_contexte();if(!$ctx['id']&&!$ctx['preview'])return '';
    $list=eco_progres_defis_par_statut('termine',$ctx);if(!$list)return '<p class="eco-progres-vide">Aucun défi terminé pour le moment.</p>';
    $html='<div class="eco-progres-table-wrap"><table class="eco-progres-table"><thead><tr><th scope="col">Défi</th><th scope="col">Date de fin</th><th scope="col">Étapes</th><th scope="col">Points</th><th scope="col">Statut</th></tr></thead><tbody>';
    foreach($list as $row){$d=$row['defi'];$r=$row['record'];$total=count($d['steps']);$html.='<tr><th scope="row">'.esc_html($d['title']).'</th><td data-label="Date de fin">'.esc_html(eco_progres_date($r)).'</td><td data-label="Étapes">'.esc_html($total.'/'.$total).'</td><td data-label="Points">+10</td><td data-label="Statut"><span class="eco-defi-badge">Terminé</span></td></tr>';}
    return $html.'</tbody></table></div>';
});
add_action('template_redirect',function(){if(is_page(array('progres','historique-des-defis')))nocache_headers();});
add_filter('render_block',function($html,$block){
    if(is_admin()||!is_page(array('progres','historique-des-defis')))return $html;
    $classes=preg_split('/\s+/',$block['attrs']['className']??'');
    if(!in_array('eco-progres-prive',$classes,true))return $html;
    $ctx=eco_progres_contexte();
    if(!$ctx['id']&&!$ctx['preview']){
        $target=home_url(is_page('progres')?'/progres/':'/historique-des-defis/');
        return '<div class="eco-defis-vide"><h2>Connecte-toi pour retrouver tes progrès</h2><p>Tes statistiques et tes réussites sont propres à ton compte.</p><a class="wp-element-button" href="'.esc_url(add_query_arg('redirect_to',$target,home_url('/connexion/'))).'">Me connecter</a></div>';
    }
    if($ctx['preview'])return '<p class="eco-defis-note">Aperçu de la maquette : exemples non enregistrés.</p>'.str_replace(array('href="/historique-des-defis/"','href="/progres/"','href="/mes-defis-en-cours/"'),array('href="/historique-des-defis/?apercu=1"','href="/progres/?apercu=1"','href="/mes-defis-en-cours/?apercu=1"'),$html);
    return $html;
},20,2);
add_action('wp_enqueue_scripts',function(){if(!is_page(array('progres','historique-des-defis','compte')))return;wp_add_inline_style('eco-card','
.entry-content>.eco-defis.alignfull{width:100%;max-width:100%!important;margin-inline:0!important}.eco-progres-prive{display:grid;gap:var(--wp--preset--spacing--lg)}.eco-progres-prive>*{margin:0!important}.eco-defis-encadre .eco-defis-retour .wp-block-button__link{display:grid;place-items:center;min-width:0;width:48px;height:48px;padding:0!important}.eco-progres-statistiques{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0}.eco-progres-stat{display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;gap:var(--wp--preset--spacing--sm);padding:4px var(--wp--preset--spacing--sm)}.eco-progres-stat+.eco-progres-stat{border-inline-start:1px solid var(--wp--preset--color--fond)}.eco-progres-stat>*{margin:0!important}.eco-progres-chiffre{font-size:clamp(1.5rem,2.4vw,2rem);line-height:1.2;color:var(--wp--preset--color--principale)}.eco-progres-colonnes{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0}.eco-progres-colonne{min-width:0;padding-inline:var(--wp--preset--spacing--lg);display:flex;flex-direction:column;gap:var(--wp--preset--spacing--sm)}.eco-progres-colonne:first-child{padding-inline-start:0}.eco-progres-colonne:last-child{padding-inline-end:0;border-inline-start:1px solid var(--wp--preset--color--fond)}.eco-progres-colonne>*{margin:0!important}.eco-progres-sous-entete{display:flex;align-items:center;justify-content:space-between;gap:var(--wp--preset--spacing--sm);flex-wrap:wrap}.eco-progres-sous-entete>*{margin:0!important}.eco-progres-prive h2{font-size:var(--wp--preset--font-size--moyenne,1.25rem);line-height:1.4}.eco-progres-sous-entete .wp-block-button__link{background:none!important;color:var(--wp--preset--color--principale)!important;border:0!important;box-shadow:none!important;padding:0!important;text-align:start;font-weight:600}.eco-progres-sous-entete .wp-block-button__link:hover{text-decoration:underline}.eco-progres-liste,.eco-progres-badges{list-style:none;padding:0;margin:0}.eco-progres-ligne{padding-block:var(--wp--preset--spacing--sm)}.eco-progres-ligne+.eco-progres-ligne{border-top:1px solid var(--wp--preset--color--fond)}.eco-progres-defi-lien{display:flex;align-items:center;gap:var(--wp--preset--spacing--sm);text-decoration:none;color:inherit}.eco-progres-defi-lien:hover strong{text-decoration:underline;color:var(--wp--preset--color--principale)}.eco-progres-miniature{width:72px;height:52px;flex-shrink:0;object-fit:cover;border-radius:var(--wp--custom--rayon--sm)}.eco-progres-ligne-contenu{flex:1;min-width:0;display:grid;gap:8px}.eco-progres-ligne-titre{display:flex;align-items:center;justify-content:space-between;gap:8px}.eco-progres-ligne-titre span,.eco-progres-date{font-size:var(--wp--preset--font-size--petite);white-space:nowrap}.eco-progres-segments{display:flex;gap:4px}.eco-progres-segments span{height:8px;border-radius:6px;flex:1;background:var(--wp--preset--color--fond)}.eco-progres-segments .is-valide{background:var(--wp--preset--color--principale)}.eco-progres-termine{display:flex;justify-content:space-between;gap:8px;align-items:center}.eco-progres-termine>div{display:flex;align-items:center;gap:8px;flex-wrap:wrap}.eco-progres-badges{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:var(--wp--preset--spacing--sm)}.eco-progres-reussite{display:grid;justify-items:center;align-content:start;gap:8px;text-align:center}.eco-progres-reussite>span:last-child{font-size:var(--wp--preset--font-size--petite)}.eco-progres-pastille{width:56px;height:56px;display:grid;place-items:center;background:var(--wp--preset--color--fond);color:var(--wp--preset--color--principale);border:1px dashed currentColor;border-radius:50%}.eco-progres-reussite.is-obtenu .eco-progres-pastille{background:var(--wp--preset--color--principale);color:var(--wp--preset--color--surface);border-color:transparent}.eco-progres-reussite.is-obtenu>span:last-child{color:var(--wp--preset--color--principale)}.eco-progres-pastille:before{content:"";background:currentColor;width:24px;height:24px;mask-size:contain;mask-repeat:no-repeat;mask-position:center}.eco-progres-pastille--impact:before{mask-image:var(--wp--custom--icones--impact)}.eco-progres-pastille--defis:before{mask-image:var(--wp--custom--icones--defis)}.eco-progres-pastille--progres:before{mask-image:var(--wp--custom--icones--progres)}.eco-progres-pastille--check:before{background:none;width:15px;height:8px;border-left:2px solid currentColor;border-bottom:2px solid currentColor;transform:rotate(-45deg)}.eco-progres-prive>.wp-block-buttons .wp-block-button__link{min-width:240px;text-align:center}.eco-progres-table-wrap{overflow-x:auto}.eco-progres-table{width:100%;border-collapse:collapse;text-align:start}.eco-progres-table th,.eco-progres-table td{padding:var(--wp--preset--spacing--sm);text-align:start;border-bottom:1px solid var(--wp--preset--color--fond)}.eco-progres-table thead{background:color-mix(in srgb,var(--wp--preset--color--texte) 7%,var(--wp--preset--color--surface))}.eco-progres-table td{white-space:nowrap}.eco-progres-vide{padding:var(--wp--preset--spacing--sm) 0;margin:0}.eco-progres-prive .eco-defis-separateur{width:100%;max-width:none}@media(max-width:1023px){.eco-progres-statistiques,.eco-progres-badges{grid-template-columns:repeat(2,minmax(0,1fr));row-gap:var(--wp--preset--spacing--lg)}.eco-progres-stat:nth-child(odd){border-inline-start:0}.eco-progres-stat:nth-child(n+3){border-top:1px solid var(--wp--preset--color--fond);padding-top:var(--wp--preset--spacing--md)}.eco-progres-colonnes{grid-template-columns:1fr;gap:var(--wp--preset--spacing--lg)}.eco-progres-colonne:nth-child(n){border-inline:0;padding-inline:0}.eco-progres-colonne:last-child{border-top:1px solid var(--wp--preset--color--fond);padding-top:var(--wp--preset--spacing--lg)}.eco-progres-sous-entete{align-items:flex-start;flex-direction:column}.eco-progres-termine{align-items:flex-start;flex-direction:column}.eco-progres-ligne-titre{flex-wrap:wrap}.eco-progres-prive>.wp-block-buttons .wp-block-button,.eco-progres-prive>.wp-block-buttons .wp-block-button__link{width:100%;min-width:0}}');},35);

add_shortcode('eco_progres_frise', '__return_empty_string');
add_shortcode('eco_progres_contact',function(){ return eco_coach_render_contact(); });

add_action('wp_enqueue_scripts',function(){if(is_page(array('progres','historique-des-defis')))wp_add_inline_style('eco-card','.eco-progres-statistiques>.eco-progres-stat,.eco-progres-colonnes>.eco-progres-colonne{margin-block:0!important}.eco-progres-chiffre,.eco-progres-ligne strong,.eco-progres-reussite strong,.eco-progres-table th{font-weight:700}.eco-progres-prive .eco-progres-sous-entete>.wp-block-buttons{margin:0!important}.eco-progres-prive .eco-progres-stat{line-height:1.55}.eco-progres-prive .eco-progres-miniature{display:block}.eco-progres-prive .eco-progres-statistiques .eco-progres-chiffre{display:block}');},36);

add_filter('render_block',function($html,$block){if(is_admin()||!is_page(array('progres','historique-des-defis'))||!current_user_can('edit_posts')||($_GET['apercu']??'')!=='1')return $html;$classes=preg_split('/\s+/',$block['attrs']['className']??'');if(in_array('eco-defis-retour',$classes,true)){$tag=new WP_HTML_Tag_Processor($html);if($tag->next_tag('a')){$tag->set_attribute('href',add_query_arg('apercu','1',$tag->get_attribute('href')));return $tag->get_updated_html();}}return $html;},25,2);

// Mon compte : les shortcodes n’affichent que les informations du membre courant.
function eco_compte_apercu(){return current_user_can('edit_posts')&&($_GET['apercu']??'')==='1';}
function eco_compte_modifier(){return ($_GET['modifier']??'')==='1'||isset($_POST['eco_membre_profil']);}
function eco_compte_membre(){
    if(eco_compte_apercu())return (object)array('id'=>0,'prenom'=>'Lina','nom'=>'Dupont','email'=>'nom@exemple.be','created_at'=>'2026-09-10 12:00:00');
    return function_exists('eco_membre_current')?eco_membre_current():null;
}
add_shortcode('eco_compte_identite',function(){
    $m=eco_compte_membre();if(!$m)return '';
    $initial=mb_strtoupper(mb_substr($m->prenom,0,1));$ts=strtotime($m->created_at.' UTC');
    return '<div class="eco-compte-identite"><span class="eco-compte-avatar" aria-hidden="true">'.esc_html($initial).'</span><div><h2>Bonjour '.esc_html($m->prenom).' !</h2><span class="eco-defi-badge">'.esc_html($ts?'Éco-citoyen depuis '.wp_date('F Y',$ts):'Membre Éco-citoyen').'</span></div></div>';
});
add_shortcode('eco_compte_champ',function($atts){
    $m=eco_compte_membre();if(!$m)return '';
    $key=shortcode_atts(array('cle'=>''),$atts)['cle'];
    if(!in_array($key,array('prenom','nom','email'),true))return '';
    return '<strong class="eco-compte-valeur">'.esc_html($m->$key).'</strong>';
});
add_shortcode('eco_compte_deconnexion',function(){
    if(eco_compte_apercu())return '<button type="button" class="wp-element-button eco-defi-contour" disabled>Me déconnecter</button>';
    if(!eco_compte_membre())return '';
    return '<form method="post" action="'.esc_url(home_url('/compte/')).'" class="eco-compte-deconnexion">'.wp_nonce_field('eco_membre_logout','eco_membre_logout',false,false).'<button type="submit" class="wp-element-button eco-defi-contour">Me déconnecter</button></form>';
});
add_shortcode('eco_compte_profil_formulaire',function(){
    $m=eco_compte_membre();if(!$m)return '';
    $demo=eco_compte_apercu();$error=$GLOBALS['eco_membre_profil_error']??'';
    $action=home_url('/compte/?modifier=1');
    $html=$error?'<p role="alert" class="eco-compte-erreur">'.esc_html($error).'</p>':'';
    $html.='<form class="eco-compte-formulaire" method="post" action="'.esc_url($action).'">';
    if(!$demo)$html.=wp_nonce_field(eco_membre_profil_nonce_action(),'eco_membre_profil',false,false);
    $html.='<div class="eco-progres-colonnes"><section class="eco-progres-colonne"><h2>Mes informations</h2><div class="eco-compte-noms"><div class="eco-champ"><label for="eco-profil-prenom">Prénom</label><input id="eco-profil-prenom" name="prenom" type="text" autocomplete="given-name" maxlength="100" required value="'.esc_attr($m->prenom).'"><small>Il s’affiche sur ton espace.</small></div><div class="eco-champ"><label for="eco-profil-nom">Nom</label><input id="eco-profil-nom" name="nom" type="text" autocomplete="family-name" maxlength="100" required value="'.esc_attr($m->nom).'"><small>Visible uniquement sur ton compte.</small></div></div><div class="eco-champ"><label for="eco-profil-email">Adresse e-mail</label><input id="eco-profil-email" name="email" type="email" autocomplete="email" maxlength="190" required value="'.esc_attr($m->email).'"><small>Utilisée pour te connecter.</small></div></section><section class="eco-progres-colonne"><h2>Mon mot de passe</h2><div class="eco-champ"><label for="eco-profil-actuel">Mot de passe actuel</label><input id="eco-profil-actuel" name="mot_de_passe_actuel" type="password" autocomplete="current-password" maxlength="4096" required><small>Confirme ton mot de passe actuel pour enregistrer.</small></div><div class="eco-champ"><label for="eco-profil-nouveau">Nouveau mot de passe</label><input id="eco-profil-nouveau" name="nouveau_mot_de_passe" type="password" autocomplete="new-password" minlength="12" maxlength="256"><small>Facultatif : 12 caractères minimum, dont un chiffre.</small></div></section></div><hr class="eco-defis-separateur"><div class="eco-compte-form-actions"><a class="wp-element-button eco-defi-contour" href="'.esc_url($demo?home_url('/compte/?apercu=1'):home_url('/compte/')).'">Annuler</a><button type="'.($demo?'button':'submit').'" class="wp-element-button"'.($demo?' disabled':'').'>Enregistrer mes modifications</button></div></form>';
    return $html;
});
add_shortcode('eco_compte_message',function(){
    if(!eco_compte_apercu()&&eco_compte_membre()&&($_GET['modifications']??'')==='ok')return '<p class="eco-defi-reussi" role="status">Ton profil a bien été mis à jour.</p>';
    return '';
});
add_filter('render_block',function($html,$block){
    if(is_admin()||!is_page('compte'))return $html;
    $classes=preg_split('/\s+/',$block['attrs']['className']??'');$editing=eco_compte_modifier();$preview=eco_compte_apercu();
    if(in_array('eco-compte-vue',$classes,true)&&$editing)return '';
    if(in_array('eco-compte-edition',$classes,true)&&!$editing)return '';
    if(in_array('eco-compte-prive',$classes,true)){
        if(!eco_compte_membre()){
            $url=home_url($editing?'/compte/?modifier=1':'/compte/');
            return '<div class="eco-defis-vide"><h2>Connecte-toi à ton espace Éco-citoyen</h2><p>Retrouve tes informations, ton bilan et tes progrès dans ton compte personnel.</p><div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="'.esc_url(add_query_arg('redirect_to',$url,home_url('/connexion/'))).'">Me connecter</a></div><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button eco-defi-contour" href="'.esc_url(add_query_arg('redirect_to',$url,home_url('/inscription/'))).'">Créer mon compte</a></div></div></div>';
        }
        if($preview)return '<p class="eco-defis-note">Aperçu de la maquette : exemples non enregistrés.</p>'.str_replace(array('href="/compte/?modifier=1"','href="/progres/"','href="/mes-defis-en-cours/"'),array('href="/compte/?modifier=1&amp;apercu=1"','href="/progres/?apercu=1"','href="/mes-defis-en-cours/?apercu=1"'),$html);
    }
    if(($block['blockName']??'')==='core/button'){
        $tag=new WP_HTML_Tag_Processor($html);
        if($tag->next_tag('a')){
            if(in_array('eco-defis-retour',$classes,true)){
                $tag->set_attribute('aria-label',$editing?'Retour à mon compte':'Retour à l’accueil');
                if($preview&&$editing)$tag->set_attribute('href',home_url('/compte/?apercu=1'));
            }
            foreach(array('eco-compte-voir-bilan'=>'Voir mon bilan','eco-compte-voir-defis'=>'Voir mes défis en cours','eco-compte-voir-progres'=>'Voir mes progrès') as $cl=>$label)if(in_array($cl,$classes,true))$tag->set_attribute('aria-label',$label);
            return $tag->get_updated_html();
        }
    }
    return $html;
},24,2);
add_action('wp_enqueue_scripts',function(){if(!is_page('compte'))return;wp_add_inline_style('eco-card','
.eco-compte-prive{display:grid;gap:var(--wp--preset--spacing--lg)}.eco-compte-prive>*{margin:0!important}.eco-compte-prive h2,.eco-compte-formulaire h2{font-size:var(--wp--preset--font-size--moyenne,1.25rem);line-height:1.4;margin:0}.eco-compte-profil-chiffres{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));align-items:center;gap:0}.eco-compte-profil-chiffres>*{margin:0!important;min-width:0}.eco-compte-identite{display:flex;align-items:center;gap:var(--wp--preset--spacing--md);padding-inline-end:var(--wp--preset--spacing--lg)}.eco-compte-identite>div{min-width:0;display:grid;gap:4px}.eco-compte-identite h2{overflow-wrap:anywhere}.eco-compte-avatar{width:64px;height:64px;flex-shrink:0;display:grid;place-items:center;background:var(--wp--preset--color--principale);color:var(--wp--preset--color--surface);border-radius:50%;font-weight:700;font-size:1.75rem}.eco-compte-identite .eco-defi-badge{justify-self:start;white-space:normal}.eco-compte-statistiques{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-inline-start:1px solid var(--wp--preset--color--fond);padding-inline-start:var(--wp--preset--spacing--md);gap:0}.eco-compte-statistiques>.eco-progres-stat{margin:0!important;min-width:0}.eco-compte-statistiques .eco-progres-chiffre{display:block;font-weight:700}.eco-compte-info-ligne,.eco-compte-raccourci{display:flex;align-items:center;justify-content:space-between;gap:var(--wp--preset--spacing--sm);min-height:56px;padding-block:var(--wp--preset--spacing--sm);margin:0!important}.eco-compte-info-ligne+.eco-compte-info-ligne,.eco-compte-raccourci+.eco-compte-raccourci{border-top:1px solid var(--wp--preset--color--fond)}.eco-compte-info-ligne>*,.eco-compte-raccourci>*{margin:0!important}.eco-compte-info-ligne>p{flex-shrink:0}.eco-compte-valeur{text-align:end;font-weight:700;overflow-wrap:anywhere;min-width:0}.eco-compte-raccourci-label{position:relative;display:flex;align-items:center;min-height:40px;padding-inline-start:56px;font-weight:700}.eco-compte-raccourci-label:before{content:"";position:absolute;inset-inline-start:0;top:50%;transform:translateY(-50%);width:40px;height:40px;border-radius:50%;background:var(--wp--preset--color--principale)}.eco-compte-raccourci-label:after{content:"";position:absolute;inset-inline-start:9px;top:50%;transform:translateY(-50%);width:22px;height:22px;background:var(--wp--preset--color--surface);mask-size:contain;mask-repeat:no-repeat;mask-position:center}.eco-compte-raccourci--impact:after{mask-image:var(--wp--custom--icones--impact)}.eco-compte-raccourci--defis:after{mask-image:var(--wp--custom--icones--defis)}.eco-compte-raccourci--progres:after{mask-image:var(--wp--custom--icones--progres)}.eco-compte-raccourci .wp-block-buttons{flex-shrink:0}.eco-compte-bas{display:flex;align-items:center;justify-content:space-between;gap:var(--wp--preset--spacing--md);flex-wrap:wrap}.eco-compte-bas>*{margin:0!important}.eco-compte-rappel{display:flex;align-items:center;gap:8px}.eco-compte-rappel:before{content:"";width:24px;height:24px;flex:0 0 24px;background:var(--wp--preset--color--principale);mask:var(--wp--custom--icones--feuille) center/contain no-repeat}.eco-compte-deconnexion,.eco-compte-bas button{margin:0}.eco-compte-bas .wp-element-button,.eco-compte-form-actions .wp-element-button{min-width:280px;text-align:center;min-height:48px;display:inline-flex;align-items:center;justify-content:center}.eco-compte-deconnexion button{cursor:pointer}.eco-compte-formulaire{display:grid;gap:var(--wp--preset--spacing--lg);margin:0}.eco-compte-formulaire .eco-progres-colonne{gap:var(--wp--preset--spacing--md)}.eco-compte-formulaire .eco-champ{display:grid;gap:8px;margin:0;min-width:0}.eco-compte-formulaire label{font-weight:700}.eco-compte-formulaire input{box-sizing:border-box;width:100%;min-width:0;min-height:48px;padding:var(--wp--preset--spacing--sm);border:1px solid var(--wp--preset--color--texte);border-radius:var(--wp--custom--rayon--sm);background:var(--wp--preset--color--surface);color:var(--wp--preset--color--texte);font:inherit}.eco-compte-formulaire input:focus-visible{outline:2px solid var(--wp--preset--color--principale);outline-offset:2px}.eco-compte-formulaire small{font-size:var(--wp--preset--font-size--petite)}.eco-compte-noms{display:grid;grid-template-columns:1fr 1fr;gap:var(--wp--preset--spacing--md)}.eco-compte-form-actions{display:flex;justify-content:flex-end;gap:var(--wp--preset--spacing--sm)}.eco-compte-erreur{color:var(--wp--preset--color--erreur);font-weight:600}.eco-compte-bas .wp-element-button:disabled,.eco-compte-form-actions .wp-element-button:disabled{opacity:.55;cursor:not-allowed}.eco-compte-prive .eco-defis-separateur{width:100%;max-width:none}@media(max-width:1023px){.eco-compte-profil-chiffres{grid-template-columns:1fr;gap:var(--wp--preset--spacing--lg)}.eco-compte-identite{padding:0}.eco-compte-statistiques{border-inline:0;border-top:1px solid var(--wp--preset--color--fond);padding-inline-start:0;padding-top:var(--wp--preset--spacing--lg)}.eco-compte-statistiques .eco-progres-stat:nth-child(n){border-top:0;padding-top:0;border-inline-start:1px solid var(--wp--preset--color--fond)}.eco-compte-statistiques .eco-progres-stat:first-child{border-inline-start:0}.eco-compte-statistiques .eco-progres-chiffre{font-size:clamp(1.2rem,4vw,1.65rem)}.eco-compte-bas{flex-direction:column;align-items:stretch}.eco-compte-bas .wp-element-button,.eco-compte-form-actions .wp-element-button{min-width:0;width:100%}.eco-compte-form-actions{flex-direction:column}.eco-compte-noms{grid-template-columns:1fr}.eco-compte-info-ligne>p{flex-shrink:1}.eco-compte-statistiques>.eco-progres-stat{padding-inline:4px}}');},37);

add_action('wp_enqueue_scripts',function(){if(is_page('compte'))wp_add_inline_style('eco-card','.eco-compte-prive .eco-progres-colonnes>.eco-progres-colonne,.eco-compte-formulaire .eco-progres-colonnes>.eco-progres-colonne{margin-block:0!important}.entry-content>.eco-zone-contact{width:100%;max-width:100%!important;margin-inline:0!important}.eco-compte-prive .eco-compte-bas .wp-element-button,.eco-compte-formulaire .eco-compte-form-actions .wp-element-button{box-sizing:border-box;padding-block:var(--wp--preset--spacing--sm);min-height:48px}.eco-compte-raccourci{min-height:64px}.eco-compte-info-ligne{min-height:56px}.eco-compte-prive .eco-progres-colonne .eco-progres-sous-entete>.wp-block-buttons{margin:0!important}.eco-compte-prive .eco-defi-reussi{color:var(--wp--preset--color--principale);background:var(--wp--preset--color--fond);padding:var(--wp--preset--spacing--sm);border-radius:var(--wp--custom--rayon--sm)}');},38);

/**
 * Ancienne version du questionnaire et du bilan (pages « Mon impact » et « Mon bilan ») : remplacée par le Coach.
 * Les pages redirigent vers le Coach ; l'ancien rendu, son script et son enregistrement ne sont plus chargés.
 * Les fonctions de données de inc/bilan.php (questions, barème, réponses enregistrées) restent utilisées par le Coach.
 */
function eco_redirige_ancien_parcours() {
	if ( is_page( 'bilan' ) ) {
		wp_safe_redirect( add_query_arg( 'bilan', '1', home_url( '/coach/' ) ) );
		exit;
	}
	if ( is_page( 'impact' ) ) {
		wp_safe_redirect( home_url( '/coach/' ) );
		exit;
	}
}
add_action( 'template_redirect', 'eco_redirige_ancien_parcours', 1 );

function eco_retire_ancien_parcours() {
	remove_action( 'template_redirect', 'eco_controle_bilan', 5 );
	remove_action( 'wp_enqueue_scripts', 'eco_bilan_donnees_questionnaire', 20 );
	remove_action( 'wp_enqueue_scripts', 'eco_enqueue_impact_script' );
	remove_shortcode( 'eco_bilan' );
}
add_action( 'init', 'eco_retire_ancien_parcours', 20 );

/**
 * Accord des compteurs (Compte, Progrès) : « 1 défi terminé », « 0 défi en cours », « 1 étape réalisée au total ».
 */
function eco_progres_stat_accord( $html, $block ) {
	$classes = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( false === strpos( $classes, 'eco-progres-stat' ) ) {
		return $html;
	}
	$html = do_shortcode( $html ); // Le compteur est un code court : on le calcule ici pour connaître le nombre.
	if ( ! preg_match( '/\d+/', wp_strip_all_tags( $html ), $nombre ) || (int) $nombre[0] > 1 ) {
		return $html;
	}
	return strtr(
		$html,
		array(
			'défis terminés'            => 'défi terminé',
			'défis en cours'            => 'défi en cours',
			'étapes réalisées au total' => 'étape réalisée au total',
		)
	);
}
add_filter( 'render_block_core/group', 'eco_progres_stat_accord', 20, 2 );

/**
 * Détail du défi : un identifiant absent ou inconnu renvoie vers la liste des défis.
 */
function eco_defi_inconnu_redirection() {
	if ( ! is_page( 'detail-du-defi' ) || 'GET' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : 'GET' ) ) {
		return;
	}
	$defi = isset( $_GET['defi'] ) && is_string( $_GET['defi'] ) ? sanitize_key( wp_unslash( $_GET['defi'] ) ) : '';
	$ids  = function_exists( 'eco_defis_ids_actifs' ) ? eco_defis_ids_actifs() : array();
	if ( '' === $defi || ! in_array( $defi, $ids, true ) ) {
		wp_safe_redirect( home_url( '/defis/' ) );
		exit;
	}
}
add_action( 'template_redirect', 'eco_defi_inconnu_redirection', 2 );

/**
 * Icône de site (feuille du logo) et description pour les moteurs de recherche.
 * L'icône n'est ajoutée que si aucune icône n'est choisie dans Apparence > Éditeur > Identité du site.
 */
function eco_icone_et_description() {
	if ( ! has_site_icon() ) {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="7" fill="#257a4b"/><path d="M8 24C4 12 14 7 25 7C25 19 19 27 8 24ZM8 24L21 11" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		echo '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,' . rawurlencode( $svg ) . '">' . "\n";
	}
	$description = 'Évalue l’impact de tes habitudes et relève des défis écologiques adaptés à ton quotidien, à Bruxelles.';
	echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
}
add_action( 'wp_head', 'eco_icone_et_description', 1 );

/**
 * Mes conseils : tutoiement des textes fixes de l'extension Eco IA (fournie par le cours, donc non modifiée).
 * Les textes sont remplacés dans la page, y compris ceux qui arrivent après coup (chargement, erreurs, résultats).
 * La mention « Vos réponses sont envoyées… » est masquée : elle répète « Tes trois réponses seront transmises… ».
 */
function eco_conseils_tutoiement() {
	if ( ! is_page( 'conseils' ) ) {
		return;
	}
	$remplacements = array(
		array( "L'IA peut se tromper : si une proposition ne vous convient pas, ignorez-la ou changez vos réponses.", "L'IA peut se tromper : si une proposition ne te convient pas, ignore-la ou modifie tes réponses." ),
		array( "Le coach prépare vos propositions. Cela prend quelques secondes. Ne fermez pas la page.", "Le coach prépare tes propositions. Cela prend quelques secondes. Ne ferme pas la page." ),
		array( "La réponse tarde à venir. Vérifiez votre connexion internet, puis réessayez.", "La réponse tarde à venir. Vérifie ta connexion internet, puis réessaie." ),
		array( "Trop de demandes en peu de temps. Patientez quelques minutes, puis réessayez. Vos réponses sont gardées.", "Trop de demandes en peu de temps. Patiente quelques minutes, puis réessaie. Tes réponses sont gardées." ),
		array( "La page a expiré. Rechargez-la pour recommencer.", "La page a expiré. Recharge-la pour recommencer." ),
		array( "La page a expiré. Rechargez-la pour continuer.", "La page a expiré. Recharge-la pour continuer." ),
		array( "Aucune proposition ne correspond à vos réponses.", "Aucune proposition ne correspond à tes réponses." ),
		array( "Vos précisions contiennent une donnée personnelle (e-mail, numéro de téléphone ou lien). Retirez-la", "Tes précisions contiennent une donnée personnelle (e-mail, numéro de téléphone ou lien). Retire-la" ),
		array( "Vos précisions contiennent une donnée personnelle. Retirez-la", "Tes précisions contiennent une donnée personnelle. Retire-la" ),
		array( "Vos précisions ne concernent pas nos fiches", "Tes précisions ne concernent pas nos fiches" ),
		array( "Vos précisions n'ont pas été prises en compte", "Tes précisions n'ont pas été prises en compte" ),
		array( "elle peut contenir des erreurs. Vérifiez-la.", "elle peut contenir des erreurs. Vérifie-la." ),
		array( "rédigé les conseils « Pour vous ».", "rédigé les conseils « Pour toi »." ),
		array( "Répondez à toutes les questions.", "Réponds à toutes les questions." ),
		array( "Répondez à la question", "Réponds à la question" ),
		array( "Répondez aux questions", "Réponds aux questions" ),
		array( "Répondez aux 3 questions.", "Réponds aux 3 questions." ),
		array( "Pour vous : ", "Pour toi : " ),
	);
	?>
	<script>
	( function ( remplacements ) {
		function corrige( racine ) {
			var marcheur = document.createTreeWalker( racine, NodeFilter.SHOW_TEXT );
			var noeud;
			while ( ( noeud = marcheur.nextNode() ) ) {
				var texte = noeud.nodeValue.replace( /[\u00a0\u202f]/g, ' ' ); // Espaces insécables de l'extension ramenées à des espaces simples pour la comparaison.
				var nouveau = texte;
				for ( var i = 0; i < remplacements.length; i++ ) {
					nouveau = nouveau.split( remplacements[ i ][0] ).join( remplacements[ i ][1] );
				}
				if ( nouveau !== texte ) {
					noeud.nodeValue = nouveau;
				}
			}
			racine.querySelectorAll( 'p' ).forEach( function ( p ) {
				if ( ! p.hidden && 0 === p.textContent.trim().indexOf( 'Vos réponses' ) ) {
					p.hidden = true;
				}
			} );
		}
		function demarre() {
			var zone = document.getElementById( 'eco-coach-parcours' ) || document.body;
			corrige( zone );
			new MutationObserver( function () {
				corrige( zone );
			} ).observe( zone, { childList: true, subtree: true, characterData: true } );
		}
		if ( 'loading' === document.readyState ) {
			document.addEventListener( 'DOMContentLoaded', demarre );
		} else {
			demarre();
		}
	} )( <?php echo wp_json_encode( $remplacements ); ?> );
	</script>
	<?php
}
add_action( 'wp_footer', 'eco_conseils_tutoiement', 50 );

/**
 * Options de démonstration de l'IA (Avec l'IA / Sans IA / IA en panne) : réservées à l'équipe.
 * Les membres du site ne reçoivent même pas le code de ces options.
 */
function eco_demo_ia_equipe_seulement( $visible ) {
	return $visible && current_user_can( 'edit_posts' );
}
add_filter( 'eco_ia_eco_bascule_visible', 'eco_demo_ia_equipe_seulement' );

