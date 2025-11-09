<?php
if (!defined(constant_name: 'ABSPATH')) {
    exit;
}

function mk_enqueue_assets(): void
{

    if (!is_singular('books') && !is_post_type_archive('books')) {
        return;
    }

    wp_enqueue_style(
        'my-books-style',
        MB_PLUGIN_URL . 'assets/css/main.css',
        array(),
        '1.0.0',
    );

    wp_enqueue_script(
        'my-books-script',
        MB_PLUGIN_URL . 'assets/js/main.js',
        array('jquery'),
        '1.0.0',
        true // based if true
    );
}
add_action('wp_enqueue_scripts', 'mk_enqueue_assets');