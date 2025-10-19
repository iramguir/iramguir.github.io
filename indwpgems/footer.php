<?php
/** Footer */
?>
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem;">
      <?php if (is_active_sidebar('footer-1')) { dynamic_sidebar('footer-1'); } ?>
      <div>
        <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'indwpgems'); ?></p>
        <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false]); ?>
      </div>
    </div>
  </div>
</footer>

<div class="cookie-bar" role="dialog" aria-live="polite" aria-label="Cookie notice">
  <div><?php echo wp_kses_post(get_theme_mod('cookie_notice_text')); ?></div>
  <button class="btn" id="cookie-accept">
    <?php echo esc_html(get_theme_mod('cookie_notice_button', __('Accept', 'indwpgems'))); ?>
  </button>
</div>

<?php wp_footer(); ?>
</body>
</html>
