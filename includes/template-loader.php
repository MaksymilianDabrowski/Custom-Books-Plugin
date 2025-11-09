<?php
if (!defined(constant_name: 'ABSPATH')) {
    exit;
}

function mk_load_custom_templates($template): string
{

    $plugin_template_path = plugin_dir_path(__FILE__) . '../templates/';

    if (is_singular('books')) {
        $new_template = $plugin_template_path . 'single-books.php';

        if (file_exists(filename: $new_template)) {
            return $new_template;
        }
    }
    if (is_post_type_archive('books')) {
        $new_template = $plugin_template_path . 'archive-books.php';

        if (file_exists(filename: $new_template)) {
            return $new_template;
        }
    }
    return $template;
}
add_filter('template_include', 'mk_load_custom_templates');