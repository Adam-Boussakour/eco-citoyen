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
