<?php
/**
 * Single Post Template
 */
get_header();
?>

<main id="primary" class="site-main">
  <?php
  if ( have_posts() ) :
    while ( have_posts() ) : the_post();

      if ( has_category('news') ) : ?>
        <div class="news-banner">
          <p>This post is part of our News coverage 📢</p>
        </div>
      <?php endif;

      get_template_part('template-parts/content', 'single');

      // Conditional sidebar
      if ( has_category('portfolio') ) {
        get_sidebar('portfolio');
      } else {
        get_sidebar();
      }

    endwhile;
  endif;
  ?>
</main>

<?php get_footer(); ?>
