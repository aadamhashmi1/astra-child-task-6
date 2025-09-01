<?php
/**
 * Portfolio Sidebar Template
 */
if ( is_active_sidebar('portfolio-sidebar') ) : ?>
  <aside class="sidebar portfolio-sidebar">
    <?php dynamic_sidebar('portfolio-sidebar'); ?>
  </aside>
<?php endif; ?>
