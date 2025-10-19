<?php
/**
 * Fallback index
 */
get_header(); ?>
<main id="primary" class="site-main">
  <div class="container" style="padding:2rem 0;">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article <?php post_class('card'); ?>>
        <header><h1 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1></header>
        <div class="entry-content"><?php the_content(); ?></div>
      </article>
    <?php endwhile; else: ?>
      <p><?php esc_html_e('No content found.', 'indwpgems'); ?></p>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
