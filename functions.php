<?php
add_action( 'init', function () {
    wp_enqueue_block_style( 'core/group', array(
        'handle' => 'eco-card',
        'src'    => get_stylesheet_directory_uri() . '/assets/css/components/card.css',
        'path'   => get_stylesheet_directory() . '/assets/css/components/card.css',
    ) );
} );