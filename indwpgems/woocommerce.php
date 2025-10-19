<?php
/**
 * WooCommerce Template Wrapper
 */
get_header(); ?>
<main id="primary" class="site-main">
  <div class="container" style="padding:2rem 0;">
    <?php woocommerce_content(); ?>
  </div>
</main>
<?php get_footer(); ?>
