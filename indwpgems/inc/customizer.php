<?php
/**
 * Customizer settings for IndWpGems
 */

if (!defined('ABSPATH')) { exit; }

add_action('customize_register', function (WP_Customize_Manager $wp_customize) {
    // Section: Header
    $wp_customize->add_section('indwpgems_header', [
        'title'       => __('Header', 'indwpgems'),
        'priority'    => 20,
        'description' => __('Configure logo and navigation.', 'indwpgems'),
    ]);

    // Use built-in custom_logo control via Site Identity

    // Section: Hero
    $wp_customize->add_section('indwpgems_hero', [
        'title'       => __('Hero Slider', 'indwpgems'),
        'priority'    => 30,
        'description' => __('Smart Slider 3 integration. Enter slider ID or shortcode.', 'indwpgems'),
    ]);

    $wp_customize->add_setting('hero_slider_id', [
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ]);
    $wp_customize->add_control('hero_slider_id', [
        'type'        => 'number',
        'section'     => 'indwpgems_hero',
        'label'       => __('Smart Slider 3 ID', 'indwpgems'),
        'description' => __('Enter the slider ID from Smart Slider 3 (e.g., 2).', 'indwpgems'),
    ]);

    $wp_customize->add_setting('hero_slider_shortcode', [
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'refresh',
    ]);
    $wp_customize->add_control('hero_slider_shortcode', [
        'type'        => 'text',
        'section'     => 'indwpgems_hero',
        'label'       => __('Smart Slider 3 Shortcode', 'indwpgems'),
        'description' => __('Alternative: Paste full shortcode like [smartslider3 slider="2"]. Overrides ID.', 'indwpgems'),
    ]);

    // Section: Home Blocks
    $wp_customize->add_section('indwpgems_home', [
        'title'       => __('Homepage Sections', 'indwpgems'),
        'priority'    => 40,
    ]);

    // Content: Loose Stones
    $wp_customize->add_setting('loose_stones_title', ['default' => __('Loose Stones', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_setting('loose_stones_text', ['default' => __('Select fine gemstones directly from the mines to market.', 'indwpgems'), 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_setting('loose_stones_image', ['sanitize_callback' => 'absint']);
    $wp_customize->add_setting('loose_stones_link', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);

    $wp_customize->add_control('loose_stones_title', ['label' => __('Loose Stones Title', 'indwpgems'), 'section' => 'indwpgems_home']);
    $wp_customize->add_control('loose_stones_text', ['label' => __('Loose Stones Text', 'indwpgems'), 'type' => 'textarea', 'section' => 'indwpgems_home']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'loose_stones_image', ['label' => __('Loose Stones Image', 'indwpgems'), 'mime_type' => 'image', 'section' => 'indwpgems_home']));
    $wp_customize->add_control('loose_stones_link', ['label' => __('Loose Stones Link', 'indwpgems'), 'section' => 'indwpgems_home']);

    // Content: Layouts of Gems
    $wp_customize->add_setting('layouts_title', ['default' => __('Layouts of Gems', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_setting('layouts_items', ['sanitize_callback' => 'sanitize_textarea_field']);
    $wp_customize->add_setting('layouts_link', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('layouts_title', ['label' => __('Layouts Title', 'indwpgems'), 'section' => 'indwpgems_home']);
    $wp_customize->add_control('layouts_items', [
        'label'   => __('Layouts Icon Grid (Label|URL|ImageID per line)', 'indwpgems'),
        'type'    => 'textarea',
        'section' => 'indwpgems_home',
    ]);
    $wp_customize->add_control('layouts_link', ['label' => __('Request Layouts Link', 'indwpgems'), 'section' => 'indwpgems_home']);

    // Content: Cabochons
    $wp_customize->add_setting('cabochons_title', ['default' => __('Cabochons', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_setting('cabochons_image', ['sanitize_callback' => 'absint']);
    $wp_customize->add_setting('cabochons_link', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('cabochons_title', ['label' => __('Cabochons Title', 'indwpgems'), 'section' => 'indwpgems_home']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'cabochons_image', ['label' => __('Cabochons Image', 'indwpgems'), 'mime_type' => 'image', 'section' => 'indwpgems_home']));
    $wp_customize->add_control('cabochons_link', ['label' => __('Cabochons Link', 'indwpgems'), 'section' => 'indwpgems_home']);

    // Content: Calibrated Sapphires
    $wp_customize->add_setting('calibrated_title', ['default' => __('Calibrated Sapphires', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_setting('calibrated_items', ['sanitize_callback' => 'sanitize_textarea_field']);
    $wp_customize->add_setting('calibrated_link', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('calibrated_title', ['label' => __('Calibrated Sapphires Title', 'indwpgems'), 'section' => 'indwpgems_home']);
    $wp_customize->add_control('calibrated_items', [
        'label'   => __('Calibrated Grid (Label|URL|ImageID per line)', 'indwpgems'),
        'type'    => 'textarea',
        'section' => 'indwpgems_home',
    ]);
    $wp_customize->add_control('calibrated_link', ['label' => __('Request Calibrated Sapphires Link', 'indwpgems'), 'section' => 'indwpgems_home']);

    // Content: Requests
    $wp_customize->add_setting('request_gems_text', ['default' => __('Let us source the very best calibrated gems for you.', 'indwpgems'), 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_setting('request_gems_link', ['default' => '#', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('request_gems_text', ['label' => __('Request Gems Text', 'indwpgems'), 'type' => 'textarea', 'section' => 'indwpgems_home']);
    $wp_customize->add_control('request_gems_link', ['label' => __('Request Gems Link', 'indwpgems'), 'section' => 'indwpgems_home']);

    // Featured products heading
    $wp_customize->add_setting('best_sellers_title', ['default' => __('Discover Our Best Sellers', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('best_sellers_title', ['label' => __('Best Sellers Heading', 'indwpgems'), 'section' => 'indwpgems_home']);

    // Info block
    $wp_customize->add_setting('info_block_text', ['default' => __('Punsiri Gems is recognized around the world for high quality collection and unique inventory.', 'indwpgems'), 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_setting('info_block_image', ['sanitize_callback' => 'absint']);
    $wp_customize->add_control('info_block_text', ['label' => __('Informational Text', 'indwpgems'), 'type' => 'textarea', 'section' => 'indwpgems_home']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'info_block_image', ['label' => __('Informational Image', 'indwpgems'), 'mime_type' => 'image', 'section' => 'indwpgems_home']));

    // Shop by sections (simple CSV of label|link|imageID)
    $wp_customize->add_setting('shop_by_shape_items', ['sanitize_callback' => 'sanitize_textarea_field']);
    $wp_customize->add_control('shop_by_shape_items', [
        'label'       => __('Shop by Shape (one per line: Label|URL|ImageID)', 'indwpgems'),
        'type'        => 'textarea',
        'section'     => 'indwpgems_home',
    ]);

    $wp_customize->add_setting('shop_by_color_items', ['sanitize_callback' => 'sanitize_textarea_field']);
    $wp_customize->add_control('shop_by_color_items', [
        'label'       => __('Shop by Color (one per line: Label|URL|ImageID)', 'indwpgems'),
        'type'        => 'textarea',
        'section'     => 'indwpgems_home',
    ]);

    // Footer cookie notice
    $wp_customize->add_section('indwpgems_footer', [
        'title'    => __('Footer & Cookies', 'indwpgems'),
        'priority' => 50,
    ]);
    $wp_customize->add_setting('cookie_notice_text', ['default' => __('This website uses cookies to ensure you get the best experience.', 'indwpgems'), 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('cookie_notice_text', ['label' => __('Cookie Notice Text', 'indwpgems'), 'type' => 'textarea', 'section' => 'indwpgems_footer']);
    $wp_customize->add_setting('cookie_notice_button', ['default' => __('Accept', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('cookie_notice_button', ['label' => __('Cookie Button Label', 'indwpgems'), 'section' => 'indwpgems_footer']);

    // WooCommerce: Request Price option for product cards
    $wp_customize->add_setting('enable_request_price', ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);
    $wp_customize->add_setting('request_price_url', ['default' => '/contact', 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_setting('request_price_label', ['default' => __('Request Price', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('enable_request_price', ['label' => __('Enable "Request Price" CTA on products', 'indwpgems'), 'type' => 'checkbox', 'section' => 'indwpgems_footer']);
    $wp_customize->add_control('request_price_url', ['label' => __('Request Price URL', 'indwpgems'), 'section' => 'indwpgems_footer']);
    $wp_customize->add_control('request_price_label', ['label' => __('Request Price Label', 'indwpgems'), 'section' => 'indwpgems_footer']);
});

/**
 * Helper to render CSV items as grid
 */
function indwpgems_parse_items_csv($csv) {
    $items = [];
    foreach (preg_split("/(\r?\n)/", (string) $csv) as $line) {
        $line = trim($line);
        if (!$line) { continue; }
        $parts = array_map('trim', explode('|', $line));
        $items[] = [
            'label' => $parts[0] ?? '',
            'url'   => $parts[1] ?? '#',
            'img'   => isset($parts[2]) ? absint($parts[2]) : 0,
        ];
    }
    return $items;
}
