<?php
/**
 * IndWpGems Theme functions and definitions
 * Author: Indunil Ramadasa
 * Text Domain: indwpgems
 */

if (!defined('INDWPGEMS_VERSION')) {
    define('INDWPGEMS_VERSION', '1.0.0');
}

define('INDWPGEMS_DIR', get_template_directory());
define('INDWPGEMS_URI', get_template_directory_uri());

// -----------------------------------------------------------------------------
// Theme setup
// -----------------------------------------------------------------------------
function indwpgems_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('customize-selective-refresh-widgets');

    // WooCommerce
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    register_nav_menus([
        'primary' => __('Primary Menu', 'indwpgems'),
        'footer'  => __('Footer Menu', 'indwpgems'),
    ]);

    add_image_size('indwpgems-card', 800, 600, true);
}
add_action('after_setup_theme', 'indwpgems_setup');

// -----------------------------------------------------------------------------
// Enqueue scripts & styles
// -----------------------------------------------------------------------------
function indwpgems_scripts() {
    wp_enqueue_style('indwpgems-style', get_stylesheet_uri(), [], INDWPGEMS_VERSION);
    wp_enqueue_style('indwpgems-main', INDWPGEMS_URI . '/assets/css/main.css', ['indwpgems-style'], INDWPGEMS_VERSION);

    wp_enqueue_script('indwpgems-main', INDWPGEMS_URI . '/assets/js/main.js', [], INDWPGEMS_VERSION, true);
    // Defer
    if (function_exists('wp_script_add_data')) {
        wp_script_add_data('indwpgems-main', 'defer', true);
    }
}
add_action('wp_enqueue_scripts', 'indwpgems_scripts');

// Body classes
function indwpgems_body_classes($classes){
    $classes[] = 'indwpgems';
    return $classes;
}
add_filter('body_class', 'indwpgems_body_classes');

// Helpers
function indwpgems_get_theme_mod(string $key, $default = ''){
    return get_theme_mod($key, $default);
}

function indwpgems_render_smartslider($slider_id){
    $slider_id = absint($slider_id);
    if ($slider_id && shortcode_exists('smartslider3')) {
        echo do_shortcode('[smartslider3 slider="' . $slider_id . '"]');
        return;
    }
    // Fallback minimal hero if plugin or slider missing
    echo '<div class="hero-fallback" style="position:relative;min-height:48vh;background:linear-gradient(135deg,#0a1f44 0%,#1e3a8a 60%,#0ea5e9 100%);"></div>';
}

// Include Customizer and WooCommerce tweaks
require_once INDWPGEMS_DIR . '/inc/customizer.php';
require_once INDWPGEMS_DIR . '/inc/woocommerce.php';

// Register widget area (optional, for footer)
function indwpgems_widgets_init(){
    register_sidebar([
        'name'          => __('Footer Widgets', 'indwpgems'),
        'id'            => 'footer-1',
        'description'   => __('Appears in the footer area.', 'indwpgems'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'indwpgems_widgets_init');

// Allow shortcodes in widgets and text
add_filter('widget_text', 'do_shortcode');

// Recommended plugins notice (subtle, non-nag)
function indwpgems_register_required_plugins(){
    // Developers may use a TGM Plugin Activation integration. For simplicity
    // we just softly recommend Smart Slider 3 and WooCommerce via readme.
}
