<?php
/** Fallback index template */
get_header(); ?>
<main class="section"><div class="container">
<?php if (have_posts()): while (have_posts()): the_post(); ?>
  <article id="post-<?php the_ID(); ?>" <?php post_class('mt-m'); ?>>
    <h1 class="section-title"><?php the_title(); ?></h1>
    <div class="content"><?php the_content(); ?></div>
  </article>
<?php endwhile; else: ?>
  <p><?php esc_html_e('No content found.', 'indwpgems'); ?></p>
<?php endif; ?>
</div></main>
<?php get_footer(); ?>
