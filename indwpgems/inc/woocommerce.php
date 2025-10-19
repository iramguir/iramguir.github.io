<?php
/** WooCommerce tweaks for IndWpGems */

// Modify add to cart text if enabled
function indwpgems_add_to_cart_text($text, $product){
    $enabled = (bool) get_theme_mod('indwpgems_wc_request_price', false);
    if (!$enabled) return $text;
    return __('Request Price', 'indwpgems');
}
add_filter('woocommerce_product_add_to_cart_text', 'indwpgems_add_to_cart_text', 10, 2);
add_filter('woocommerce_product_single_add_to_cart_text', 'indwpgems_add_to_cart_text', 10, 2);

// Link button to contact page when request price is enabled
function indwpgems_loop_add_to_cart_link($button, $product, $args){
    $enabled = (bool) get_theme_mod('indwpgems_wc_request_price', false);
    if (!$enabled) return $button;
    $url = esc_url(get_theme_mod('indwpgems_wc_request_link', home_url('/contact')));
    $label = esc_html__('Request Price', 'indwpgems');
    $classes = 'button product_type_simple';
    return '<a href="' . $url . '" data-product_id="' . esc_attr($product->get_id()) . '" class="' . esc_attr($classes) . '">' . $label . '</a>';
}
add_filter('woocommerce_loop_add_to_cart_link', 'indwpgems_loop_add_to_cart_link', 10, 3);

// Optionally hide prices when request price is on (non-invasive; keeps cart/checkout intact if disabled)
function indwpgems_maybe_hide_price($price_html, $product){
    $enabled = (bool) get_theme_mod('indwpgems_wc_request_price', false);
    if ($enabled) return '';
    return $price_html;
}
add_filter('woocommerce_get_price_html', 'indwpgems_maybe_hide_price', 10, 2);
