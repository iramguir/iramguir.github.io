<?php
/** Footer template */
?>
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <?php if (is_active_sidebar('footer-1')) : ?>
      <div class="footer-widgets">
        <?php dynamic_sidebar('footer-1'); ?>
      </div>
    <?php endif; ?>
    <div class="copyright mt-m">&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'indwpgems'); ?></div>
  </div>
</footer>

<?php
// Cookie notice
$cookie_text = get_theme_mod('indwpgems_cookie_text', __('This website uses cookies to ensure you get the best experience.', 'indwpgems'));
$cookie_btn  = get_theme_mod('indwpgems_cookie_button', __('Accept', 'indwpgems'));
?>
<div class="cookie-bar" id="ind-cookie" role="region" aria-label="Cookie notice" aria-live="polite">
  <span><?php echo wp_kses_post($cookie_text); ?></span>
  <button class="accept" id="ind-cookie-accept" type="button"><?php echo esc_html($cookie_btn); ?></button>
</div>

<?php wp_footer(); ?>
</body>
</html>
