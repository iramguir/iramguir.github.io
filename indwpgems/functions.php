<?php
/**
 * IndWpGems functions and definitions
 *
 * @package IndWpGems
 */

if (!defined('INDWPGEMS_VERSION')) {
    define('INDWPGEMS_VERSION', '1.0.0');
}

// Theme setup
add_action('after_setup_theme', function () {
    // Title tag & thumbnails
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 220,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // HTML5 markup
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'comment-form', 'comment-list', 'style', 'script']);

    // WooCommerce
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 600,
        'single_image_width'    => 900,
        'product_grid'          => [
            'default_rows'    => 3,
            'min_rows'        => 1,
            'max_rows'        => 6,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 6,
        ],
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'indwpgems'),
        'footer'  => __('Footer Menu', 'indwpgems'),
    ]);
});

// Enqueue assets
add_action('wp_enqueue_scripts', function () {
    $theme_uri = get_template_directory_uri();
    wp_enqueue_style('indwpgems-style', $theme_uri . '/style.css', [], INDWPGEMS_VERSION);

    // Google Fonts minimal, system fallback heavily used
    wp_enqueue_style('indwpgems-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', [], null);

    wp_enqueue_script('indwpgems-theme', $theme_uri . '/assets/js/theme.js', ['jquery'], INDWPGEMS_VERSION, true);

    // Pass data to JS
    wp_localize_script('indwpgems-theme', 'indwpgems', [
        'cookieAccepted' => isset($_COOKIE['indwpgems_cookie_ok']) ? '1' : '0',
    ]);

    // Ensure Smart Slider 3 styles have room if plugin is active
    if (defined('NEXTEND_SMARTSLIDER_3_VERSION')) {
        wp_enqueue_style('smart-slider-compat', $theme_uri . '/assets/css/ss3-compat.css', [], INDWPGEMS_VERSION);
    }
});

// Widget areas if needed
add_action('widgets_init', function () {
    register_sidebar([
        'name'          => __('Footer Widgets', 'indwpgems'),
        'id'            => 'footer-1',
        'before_widget' => '<section class="widget">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
});

// Include Customizer
require get_template_directory() . '/inc/customizer.php';

// Tweak Woo wrappers for better containers
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper');
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end');
add_action('woocommerce_before_main_content', function () {
    echo '<main id="primary" class="site-main"><div class="container" style="padding:2rem 0;">';
}, 1);
add_action('woocommerce_after_main_content', function () {
    echo '</div></main>';
}, 100);

// Add body class for home builder
add_filter('body_class', function ($classes) {
    if (is_front_page()) {
        $classes[] = 'indwpgems-home';
    }
    return $classes;
});

// Helper: output Smart Slider 3 by Customizer option
function indwpgems_render_slider() {
    $slider_shortcode = get_theme_mod('hero_slider_shortcode');
    if (!$slider_shortcode) {
        $slider_id = get_theme_mod('hero_slider_id');
        if ($slider_id) {
            $slider_shortcode = '[smartslider3 slider="' . esc_attr($slider_id) . '"]';
        }
    }
    if ($slider_shortcode) {
        echo '<div class="smart-slider-wrapper" aria-label="Homepage hero slider">' . do_shortcode($slider_shortcode) . '</div>';
    }
}

// WooCommerce product loop: add Request Price button optionally
add_action('woocommerce_after_shop_loop_item', function () {
    if (get_theme_mod('enable_request_price')) {
        $label = get_theme_mod('request_price_label', __('Request Price', 'indwpgems'));
        $url   = get_theme_mod('request_price_url', '/contact');
        echo '<p style="margin:.5rem 0 0"><a class="btn outline" href="' . esc_url($url) . '">' . esc_html($label) . '</a></p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}, 15);

// Register image sizes for grids
add_action('after_setup_theme', function () {
    add_image_size('indwpgems-card', 600, 400, true);
});

// Accessibility: skip link
add_action('wp_body_open', function () {
    echo '<a class="screen-reader-text" href="#primary">' . esc_html__('Skip to content', 'indwpgems') . '</a>';
});
