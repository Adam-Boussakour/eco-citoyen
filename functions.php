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

    // Mon impact et Mon bilan : la zone contact garde un fond blanc uni, sans motif (maquettes).
    if ( is_page( array( ECO_PAGE_QUESTIONNAIRE, ECO_PAGE_BILAN ) ) ) {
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
