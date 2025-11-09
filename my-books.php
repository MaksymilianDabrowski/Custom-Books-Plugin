<?php
/**
 * Plugin Name:       My books plugin (Zadanie Rekrutacyjne)
 * Description:       Dodaje Custom Post Type "Książki" wraz z polami ACF i szablonami.
 * Version:           1.0.0
 * Author:            Maksymilian Dąbrowski
 */

if (!defined(constant_name: 'ABSPATH')) {
    exit;
}

define(constant_name: 'MB_PLUGIN_PATH', value: plugin_dir_path(__FILE__));
define(constant_name: 'MB_PLUGIN_URL', value: plugin_dir_url(__FILE__));

require_once MB_PLUGIN_PATH . 'includes/post-types.php';
require_once MB_PLUGIN_PATH . 'includes/acf-fields.php';
require_once MB_PLUGIN_PATH . 'includes/template-loader.php';
require_once MB_PLUGIN_PATH . 'includes/assets.php';