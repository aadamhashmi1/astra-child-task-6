<?php
/**
 * Footer Template
 */
?>

<footer id="colophon" class="site-footer">
  <?php if ( is_page('about') ) : ?>
    <div class="about-cta">
      Want to work with us? <a href="/contact">Get in touch</a> today!
    </div>
  <?php endif; ?>

  <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
