<?php
/**
 * Header template
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header" role="banner" aria-label="Primary">
  <div class="header-inner container">
    <div class="site-logo">
      <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
        <?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
          <span style="font-weight:800;color:var(--ind-primary);font-size:20px;letter-spacing:.04em;">IndWpGems</span>
        <?php } ?>
      </a>
    </div>
    <nav class="primary-nav" role="navigation" aria-label="Main Navigation">
      <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'menu',
          'fallback_cb'    => function(){
              echo '<ul class="menu">'
                . '<li><a href="' . esc_url(get_permalink(wc_get_page_id('shop'))) . '">' . esc_html__('Shop', 'indwpgems') . '</a></li>'
                . '<li><a href="' . esc_url(home_url('/about')) . '">' . esc_html__('About', 'indwpgems') . '</a></li>'
                . '<li><a href="' . esc_url(home_url('/contact')) . '">' . esc_html__('Contact', 'indwpgems') . '</a></li>'
                . '<li><a href="' . esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))) . '">' . esc_html__('Login / Sign Up', 'indwpgems') . '</a></li>'
                . '</ul>';
          }
        ]);
      ?>
    </nav>
  </div>
</header>
