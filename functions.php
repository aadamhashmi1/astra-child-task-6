<?php
// Enqueue parent theme styles
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('astra-parent-style', get_template_directory_uri() . '/style.css');
});

// Register custom sidebar for portfolio category
function aadam_register_sidebars() {
    register_sidebar([
        'name' => 'Portfolio Sidebar',
        'id' => 'portfolio-sidebar',
        'description' => 'Sidebar for portfolio category',
        'before_widget' => '<div class="widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'aadam_register_sidebars');
