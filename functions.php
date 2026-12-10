<?php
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
