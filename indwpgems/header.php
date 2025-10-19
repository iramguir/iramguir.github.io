<?php
/**
 * The header for our theme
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
<header class="site-header" role="banner">
  <div class="container header-inner">
    <div class="site-branding">
      <?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
        <a class="site-title" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
      <?php } ?>
    </div>
    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">☰</button>
    <nav class="primary-nav" id="primary-menu" role="navigation" aria-label="Primary">
      <?php
        wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'fallback_cb'    => function () {
            $shop_url = function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop');
            echo '<ul class="menu"><li><a href="' . esc_url($shop_url) . '">' . esc_html__('Shop', 'indwpgems') . '</a></li>';
            echo '<li><a href="#about">' . esc_html__('About', 'indwpgems') . '</a></li>';
            echo '<li><a href="#contact">' . esc_html__('Contact', 'indwpgems') . '</a></li>';
            if (!is_user_logged_in()) {
              echo '<li><a href="' . esc_url(wp_login_url()) . '">' . esc_html__('Login/Sign Up', 'indwpgems') . '</a></li>';
            } else {
              echo '<li><a href="' . esc_url(wp_logout_url()) . '">' . esc_html__('Logout', 'indwpgems') . '</a></li>';
            }
            echo '</ul>';
          },
          'menu_class'     => 'menu',
        ]);
      ?>
    </nav>
  </div>
</header>
