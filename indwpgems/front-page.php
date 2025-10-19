<?php
/**
 * Front Page template for IndWpGems
 */
get_header();
?>
<main id="primary" class="site-main">
  <section class="hero" aria-label="Hero">
    <?php indwpgems_render_slider(); ?>
  </section>

  <section class="section" id="loose-stones">
    <div class="container grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); align-items: center;">
      <div>
        <h2 class="section-title"><?php echo esc_html(get_theme_mod('loose_stones_title')); ?></h2>
        <p class="muted"><?php echo wp_kses_post(get_theme_mod('loose_stones_text')); ?></p>
        <?php if ($link = get_theme_mod('loose_stones_link')): ?>
          <a class="btn" href="<?php echo esc_url($link); ?>"><?php esc_html_e('View Loose Stones', 'indwpgems'); ?></a>
        <?php endif; ?>
      </div>
      <div>
        <?php if ($img = get_theme_mod('loose_stones_image')): ?>
          <?php echo wp_get_attachment_image($img, 'large', false, ['loading' => 'lazy', 'alt' => '']); ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section" id="layouts">
    <div class="container">
      <h2 class="section-title"><?php echo esc_html(get_theme_mod('layouts_title')); ?></h2>
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));">
        <?php foreach (indwpgems_parse_items_csv(get_theme_mod('layouts_items')) as $item): ?>
          <a class="card" href="<?php echo esc_url($item['url']); ?>" aria-label="<?php echo esc_attr($item['label']); ?>">
            <?php if ($item['img']) echo wp_get_attachment_image($item['img'], 'thumbnail', false, ['loading' => 'lazy', 'alt' => '']); ?>
            <div style="text-align:center; margin-top:.5rem; font-weight:600;"><?php echo esc_html($item['label']); ?></div>
          </a>
        <?php endforeach; ?>
      </div>
      <?php if ($link = get_theme_mod('layouts_link')): ?>
        <div style="margin-top:1rem; text-align:center;">
          <a class="btn outline" href="<?php echo esc_url($link); ?>"><?php esc_html_e('Request Layouts', 'indwpgems'); ?></a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section" id="best-sellers">
    <div class="container">
      <h2 class="section-title"><?php echo esc_html(get_theme_mod('best_sellers_title')); ?></h2>
      <?php echo do_shortcode('[products limit="8" columns="4" visibility="featured" orderby="date" order="DESC"]'); ?>
    </div>
  </section>

  <section class="section" id="info-block">
    <div class="container grid" style="grid-template-columns: repeat(auto-fit, minmax(260px,1fr)); align-items: center;">
      <div>
        <p class="muted" style="font-size:1.125rem; line-height:1.9;">
          <?php echo wp_kses_post(get_theme_mod('info_block_text')); ?>
        </p>
      </div>
      <div>
        <?php if ($img = get_theme_mod('info_block_image')): ?>
          <div class="card">
            <?php echo wp_get_attachment_image($img, 'large', false, ['loading' => 'lazy', 'alt' => '']); ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="section" id="calibrated-sapphires">
    <div class="container">
      <h2 class="section-title"><?php echo esc_html(get_theme_mod('calibrated_title')); ?></h2>
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));">
        <?php foreach (indwpgems_parse_items_csv(get_theme_mod('calibrated_items')) as $item): ?>
          <a class="card" href="<?php echo esc_url($item['url']); ?>" aria-label="<?php echo esc_attr($item['label']); ?>">
            <?php if ($item['img']) echo wp_get_attachment_image($item['img'], 'thumbnail', false, ['loading' => 'lazy', 'alt' => '']); ?>
            <div style="text-align:center; margin-top:.5rem; font-weight:600;"><?php echo esc_html($item['label']); ?></div>
          </a>
        <?php endforeach; ?>
      </div>
      <?php if ($link = get_theme_mod('calibrated_link')): ?>
        <div style="margin-top:1rem; text-align:center;">
          <a class="btn outline" href="<?php echo esc_url($link); ?>"><?php esc_html_e('Request Calibrated Sapphires', 'indwpgems'); ?></a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="section" id="shop-by-shape">
    <div class="container">
      <h2 class="section-title"><?php esc_html_e('Shop by Shape', 'indwpgems'); ?></h2>
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));">
        <?php foreach (indwpgems_parse_items_csv(get_theme_mod('shop_by_shape_items')) as $item): ?>
          <a class="card" href="<?php echo esc_url($item['url']); ?>" aria-label="<?php echo esc_attr($item['label']); ?>">
            <?php if ($item['img']) echo wp_get_attachment_image($item['img'], 'thumbnail', false, ['loading' => 'lazy', 'alt' => '']); ?>
            <div style="text-align:center; margin-top:.5rem; font-weight:600;"><?php echo esc_html($item['label']); ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="shop-by-color">
    <div class="container">
      <h2 class="section-title"><?php esc_html_e('Shop by Color', 'indwpgems'); ?></h2>
      <div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));">
        <?php foreach (indwpgems_parse_items_csv(get_theme_mod('shop_by_color_items')) as $item): ?>
          <a class="card" href="<?php echo esc_url($item['url']); ?>" aria-label="<?php echo esc_attr($item['label']); ?>">
            <?php if ($item['img']) echo wp_get_attachment_image($item['img'], 'thumbnail', false, ['loading' => 'lazy', 'alt' => '']); ?>
            <div style="text-align:center; margin-top:.5rem; font-weight:600;"><?php echo esc_html($item['label']); ?></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="request-gems">
    <div class="container grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); align-items: center;">
      <div>
        <h2 class="section-title"><?php esc_html_e('Request Gems', 'indwpgems'); ?></h2>
        <p class="muted"><?php echo wp_kses_post(get_theme_mod('request_gems_text')); ?></p>
      </div>
      <div>
        <?php if ($link = get_theme_mod('request_gems_link')): ?>
          <a class="btn" href="<?php echo esc_url($link); ?>"><?php esc_html_e('Get in Touch', 'indwpgems'); ?></a>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>
<?php get_footer(); ?>
