<?php

if (!defined(constant_name: 'ABSPATH')) {
    exit;
}

function mk_register_cpt_books(): void
{
    $labels = [
        'name' => 'Książki',
        'singular_name' => 'Książka',
        'add_new_item' => 'Dodaj nową książkę',
        'edit_item' => 'Edytuj książkę',
        'all_items' => 'Wszystkie książki',
        'view_item' => 'Zobacz książkę',
        'search_items' => 'Szukaj książek',
    ];

    $args = [
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'supports' => ['title', 'editor'],
        'menu_icon' => 'dashicons-book',
        'rewrite' => ['slug' => 'books'],
    ];

    register_post_type('books', $args);
}
add_action('init', 'mk_register_cpt_books');