<?php
/**
 * Theme Customizer for IndWpGems
 */

function indwpgems_customize_register(WP_Customize_Manager $wp_customize){
    // Panel for theme options
    $wp_customize->add_panel('indwpgems_panel', [
        'title'       => __('IndWpGems Options', 'indwpgems'),
        'description' => __('Configure the homepage sections, Smart Slider 3 hero, and WooCommerce integration.', 'indwpgems'),
        'priority'    => 10,
    ]);

    // ------------------ Hero / Smart Slider 3 ------------------
    $wp_customize->add_section('indwpgems_hero', [
        'title'  => __('Hero (Smart Slider 3)', 'indwpgems'),
        'panel'  => 'indwpgems_panel',
        'priority' => 10,
    ]);

    $wp_customize->add_setting('indwpgems_slider_id', [
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ]);
    $wp_customize->add_control('indwpgems_slider_id', [
        'label'       => __('Smart Slider 3: Slider ID', 'indwpgems'),
        'description' => __('Create a slider in Smart Slider 3 and enter its numeric ID. The theme will embed [smartslider3 slider="ID"].', 'indwpgems'),
        'section'     => 'indwpgems_hero',
        'type'        => 'number',
    ]);

    // ------------------ Content Blocks ------------------
    $wp_customize->add_section('indwpgems_blocks', [
        'title'  => __('Content Blocks', 'indwpgems'),
        'panel'  => 'indwpgems_panel',
        'priority' => 20,
    ]);

    $blocks = [
        'loose'      => __('Loose Stones', 'indwpgems'),
        'layouts'    => __('Layouts of Gems', 'indwpgems'),
        'cabochons'  => __('Cabochons', 'indwpgems'),
        'pairs'      => __('Pairs', 'indwpgems'),
        'calibrated' => __('Calibrated Sapphires', 'indwpgems'),
        'request'    => __('Request Gems', 'indwpgems'),
    ];
    foreach($blocks as $key => $label){
        $wp_customize->add_setting("indwpgems_{$key}_title", [ 'default' => $label, 'sanitize_callback' => 'sanitize_text_field' ]);
        $wp_customize->add_control("indwpgems_{$key}_title", [ 'label' => sprintf(__('%s: Title', 'indwpgems'), $label), 'section' => 'indwpgems_blocks', 'type' => 'text' ]);

        $wp_customize->add_setting("indwpgems_{$key}_text", [ 'default' => '', 'sanitize_callback' => 'wp_kses_post' ]);
        $wp_customize->add_control("indwpgems_{$key}_text", [ 'label' => sprintf(__('%s: Text', 'indwpgems'), $label), 'section' => 'indwpgems_blocks', 'type' => 'textarea' ]);

        $wp_customize->add_setting("indwpgems_{$key}_image", [ 'default' => 0, 'sanitize_callback' => 'absint' ]);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, "indwpgems_{$key}_image", [
            'label'   => sprintf(__('%s: Image', 'indwpgems'), $label),
            'section' => 'indwpgems_blocks',
            'mime_type' => 'image',
        ]));

        $wp_customize->add_setting("indwpgems_{$key}_button_label", [ 'default' => __('Learn more', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field' ]);
        $wp_customize->add_control("indwpgems_{$key}_button_label", [ 'label' => sprintf(__('%s: Button Label', 'indwpgems'), $label), 'section' => 'indwpgems_blocks', 'type' => 'text' ]);

        $wp_customize->add_setting("indwpgems_{$key}_button_link", [ 'default' => home_url('/'), 'sanitize_callback' => 'esc_url_raw' ]);
        $wp_customize->add_control("indwpgems_{$key}_button_link", [ 'label' => sprintf(__('%s: Button Link', 'indwpgems'), $label), 'section' => 'indwpgems_blocks', 'type' => 'url' ]);
    }

    // ------------------ Featured products ------------------
    $wp_customize->add_section('indwpgems_featured', [
        'title'  => __('Featured Products', 'indwpgems'),
        'panel'  => 'indwpgems_panel',
        'priority' => 30,
    ]);
    $wp_customize->add_setting('indwpgems_featured_title', ['default' => __('Discover Our Best Sellers', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('indwpgems_featured_title', ['label' => __('Section Title', 'indwpgems'), 'section' => 'indwpgems_featured', 'type' => 'text']);
    $wp_customize->add_setting('indwpgems_featured_sub', ['default' => '', 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('indwpgems_featured_sub', ['label' => __('Subtitle', 'indwpgems'), 'section' => 'indwpgems_featured', 'type' => 'text']);
    $wp_customize->add_setting('indwpgems_featured_shortcode', ['default' => '[products limit="8" columns="4" orderby="popularity"]', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('indwpgems_featured_shortcode', ['label' => __('WooCommerce Shortcode', 'indwpgems'), 'description' => __('Examples: [products], [best_selling_products], or Smart Slider 3 shortcodes.', 'indwpgems'), 'section' => 'indwpgems_featured', 'type' => 'textarea']);

    // ------------------ Informational ------------------
    $wp_customize->add_section('indwpgems_info', [
        'title'  => __('Informational Section', 'indwpgems'),
        'panel'  => 'indwpgems_panel',
        'priority' => 40,
    ]);
    $wp_customize->add_setting('indwpgems_info_title', ['default' => __('Craftsmanship & Provenance', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('indwpgems_info_title', ['label' => __('Title', 'indwpgems'), 'section' => 'indwpgems_info', 'type' => 'text']);
    $wp_customize->add_setting('indwpgems_info_sub', ['default' => __('Recognized globally for high quality and unique inventory.', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('indwpgems_info_sub', ['label' => __('Subtitle', 'indwpgems'), 'section' => 'indwpgems_info', 'type' => 'text']);
    $wp_customize->add_setting('indwpgems_info_text', ['default' => '', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('indwpgems_info_text', ['label' => __('Body Text', 'indwpgems'), 'section' => 'indwpgems_info', 'type' => 'textarea']);
    $wp_customize->add_setting('indwpgems_info_image', ['default' => 0, 'sanitize_callback' => 'absint']);
    $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'indwpgems_info_image', [ 'label' => __('Side Image', 'indwpgems'), 'section' => 'indwpgems_info', 'mime_type' => 'image' ]));
    $wp_customize->add_setting('indwpgems_info_logos', ['default' => '', 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('indwpgems_info_logos', [
        'label'       => __('Logo images (one per line)', 'indwpgems'),
        'description' => __('Enter either attachment IDs or absolute URLs, one per line. Example: 123 | https://example.com/logo.png', 'indwpgems'),
        'section'     => 'indwpgems_info',
        'type'        => 'textarea',
    ]);

    // ------------------ Grids (Shape & Color) ------------------
    $wp_customize->add_section('indwpgems_grids', [
        'title'  => __('Shop by Shape & Color', 'indwpgems'),
        'panel'  => 'indwpgems_panel',
        'priority' => 50,
    ]);
    $wp_customize->add_setting('indwpgems_shapes_json', ['default' => '', 'sanitize_callback' => 'indwpgems_sanitize_lines']);
    $wp_customize->add_control('indwpgems_shapes_json', [
        'label'       => __('Shapes (one per line)', 'indwpgems'),
        'description' => __('Format: Label | image ID/URL | link. Example: Round | 321 | /shop/?filter_pa_shape=round', 'indwpgems'),
        'section'     => 'indwpgems_grids', 'type' => 'textarea'
    ]);
    $wp_customize->add_setting('indwpgems_colors_json', ['default' => '', 'sanitize_callback' => 'indwpgems_sanitize_lines']);
    $wp_customize->add_control('indwpgems_colors_json', [
        'label'       => __('Colors (one per line)', 'indwpgems'),
        'description' => __('Format: Label | image ID/URL | link. Example: Blue | 654 | /shop/?filter_pa_color=blue', 'indwpgems'),
        'section'     => 'indwpgems_grids', 'type' => 'textarea'
    ]);

    // ------------------ Cookie Notice ------------------
    $wp_customize->add_section('indwpgems_cookie', [
        'title'  => __('Cookie Notice', 'indwpgems'),
        'panel'  => 'indwpgems_panel',
        'priority' => 60,
    ]);
    $wp_customize->add_setting('indwpgems_cookie_text', ['default' => __('This website uses cookies to ensure you get the best experience.', 'indwpgems'), 'sanitize_callback' => 'wp_kses_post']);
    $wp_customize->add_control('indwpgems_cookie_text', ['label' => __('Message', 'indwpgems'), 'section' => 'indwpgems_cookie', 'type' => 'textarea']);
    $wp_customize->add_setting('indwpgems_cookie_button', ['default' => __('Accept', 'indwpgems'), 'sanitize_callback' => 'sanitize_text_field']);
    $wp_customize->add_control('indwpgems_cookie_button', ['label' => __('Button Label', 'indwpgems'), 'section' => 'indwpgems_cookie', 'type' => 'text']);

    // ------------------ WooCommerce: Request Price ------------------
    $wp_customize->add_section('indwpgems_wc', [
        'title'  => __('WooCommerce', 'indwpgems'),
        'panel'  => 'indwpgems_panel',
        'priority' => 70,
    ]);
    $wp_customize->add_setting('indwpgems_wc_request_price', ['default' => false, 'sanitize_callback' => 'rest_sanitize_boolean']);
    $wp_customize->add_control('indwpgems_wc_request_price', ['label' => __('Replace "Add to cart" with "Request Price"', 'indwpgems'), 'section' => 'indwpgems_wc', 'type' => 'checkbox']);
    $wp_customize->add_setting('indwpgems_wc_request_link', ['default' => home_url('/contact'), 'sanitize_callback' => 'esc_url_raw']);
    $wp_customize->add_control('indwpgems_wc_request_link', ['label' => __('Request Price Link (contact page)', 'indwpgems'), 'section' => 'indwpgems_wc', 'type' => 'url']);
}
add_action('customize_register', 'indwpgems_customize_register');

function indwpgems_sanitize_lines($input){
    $lines = preg_split('/\r\n|\r|\n/', (string) $input);
    $clean = [];
    foreach ($lines as $line) {
        $line = trim(wp_kses_post($line));
        if ($line !== '') $clean[] = $line;
    }
    return implode("\n", $clean);
}
