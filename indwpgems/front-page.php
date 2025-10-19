<?php
/**
 * Front Page template for IndWpGems
 */
get_header();
$slider_id = get_theme_mod('indwpgems_slider_id', 0);
?>

<section class="hero" id="hero">
  <div class="hero-inner">
    <?php indwpgems_render_smartslider($slider_id); ?>
    <?php // Optional overlay text as assistive content (Smart Slider handles text inside slides). ?>
  </div>
</section>

<?php
// Content blocks config keys
$blocks = [
  'loose'      => __('Loose Stones', 'indwpgems'),
  'layouts'    => __('Layouts of Gems', 'indwpgems'),
  'cabochons'  => __('Cabochons', 'indwpgems'),
  'pairs'      => __('Pairs', 'indwpgems'),
  'calibrated' => __('Calibrated Sapphires', 'indwpgems'),
  'request'    => __('Request Gems', 'indwpgems'),
];
?>

<section class="section" id="content-blocks">
  <div class="container">
    <div class="grid cols-3">
      <?php foreach ($blocks as $key => $label):
        $title = get_theme_mod("indwpgems_{$key}_title", $label);
        $text  = get_theme_mod("indwpgems_{$key}_text", '');
        $imgid = absint(get_theme_mod("indwpgems_{$key}_image", 0));
        $btn   = get_theme_mod("indwpgems_{$key}_button_label", __('Learn more', 'indwpgems'));
        $link  = get_theme_mod("indwpgems_{$key}_button_link", home_url('/')); ?>
        <article class="card">
          <?php if ($imgid) : ?>
            <?php echo wp_get_attachment_image($imgid, 'indwpgems-card', false, ['loading' => 'lazy']); ?>
          <?php endif; ?>
          <div class="card-body">
            <h3><?php echo esc_html($title); ?></h3>
            <?php if ($text) : ?><p><?php echo esc_html($text); ?></p><?php endif; ?>
            <?php if ($link) : ?><a class="btn" href="<?php echo esc_url($link); ?>"><?php echo esc_html($btn); ?></a><?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section" id="best-sellers">
  <div class="container">
    <h2 class="section-title"><?php echo esc_html(get_theme_mod('indwpgems_featured_title', __('Discover Our Best Sellers', 'indwpgems'))); ?></h2>
    <div class="section-sub"><?php echo esc_html(get_theme_mod('indwpgems_featured_sub', '')); ?></div>
    <div>
      <?php echo do_shortcode(get_theme_mod('indwpgems_featured_shortcode', '[products limit="8" columns="4" orderby="popularity"]')); ?>
    </div>
  </div>
</section>

<section class="section" id="info">
  <div class="container info">
    <div>
      <h2 class="section-title"><?php echo esc_html(get_theme_mod('indwpgems_info_title', __('Craftsmanship & Provenance', 'indwpgems'))); ?></h2>
      <div class="section-sub"><?php echo esc_html(get_theme_mod('indwpgems_info_sub', __('Recognized globally for high quality and unique inventory.', 'indwpgems'))); ?></div>
      <div class="mt-m">
        <?php echo wp_kses_post(wpautop(get_theme_mod('indwpgems_info_text', ''))); ?>
      </div>
      <?php
      $logos_json = trim((string) get_theme_mod('indwpgems_info_logos', ''));
      if ($logos_json) :
          echo '<div class="logo-row">';
          $lines = preg_split('/\r\n|\r|\n/', $logos_json);
          foreach ($lines as $line) {
              $parts = array_map('trim', explode('|', $line));
              $img = $parts[0] ?? '';
              if (is_numeric($img)) {
                  $img_tag = wp_get_attachment_image((int)$img, 'thumbnail', false, ['loading' => 'lazy']);
                  if ($img_tag) { echo $img_tag; }
              } elseif ($img) {
                  echo '<img src="' . esc_url($img) . '" alt="" loading="lazy">';
              }
          }
          echo '</div>';
      endif; ?>
    </div>
    <div>
      <?php $info_img = absint(get_theme_mod('indwpgems_info_image', 0));
      if ($info_img) { echo wp_get_attachment_image($info_img, 'large', false, ['loading' => 'lazy']); } ?>
    </div>
  </div>
</section>

<?php
function indwpgems_render_icon_grid($setting_key, $title_default){
    $json = trim((string) get_theme_mod($setting_key, ''));
    if (!$json) { return; }
    echo '<section class="section"><div class="container">';
    echo '<h2 class="section-title">' . esc_html($title_default) . '</h2>';
    echo '<div class="icon-grid">';
    $lines = preg_split('/\r\n|\r|\n/', $json);
    foreach ($lines as $line) {
        if (!$line) { continue; }
        // Format: Label | imageUrlOrAttachmentId | link
        $parts = array_map('trim', explode('|', $line));
        $label = $parts[0] ?? '';
        $image = $parts[1] ?? '';
        $link  = $parts[2] ?? '';
        $image_html = '';
        if (is_numeric($image)) {
            $image_html = wp_get_attachment_image((int)$image, 'medium', false, ['loading' => 'lazy']);
        } elseif ($image) {
            $image_html = '<img src="' . esc_url($image) . '" alt="' . esc_attr($label) . '" loading="lazy">';
        }
        $tile = '<div class="icon-tile">' . $image_html . '<span>' . esc_html($label) . '</span></div>';
        if ($link) { $tile = '<a class="icon-tile" href="' . esc_url($link) . '">' . $image_html . '<span>' . esc_html($label) . '</span></a>'; }
        echo $tile;
    }
    echo '</div></div></section>';
}

indwpgems_render_icon_grid('indwpgems_shapes_json', __('Shop by Shape', 'indwpgems'));
indwpgems_render_icon_grid('indwpgems_colors_json', __('Shop by Color', 'indwpgems'));
?>

<?php get_footer(); ?>
