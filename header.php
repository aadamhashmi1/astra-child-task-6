<?php
/**
 * Header Template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header>
  <div class="site-branding">
    <h1><?php bloginfo('name'); ?></h1>
  </div>

  <div class="user-greeting">
    <?php if ( is_user_logged_in() ) : ?>
      Welcome back, <?php echo esc_html( wp_get_current_user()->display_name ); ?>!
    <?php else : ?>
      <a href="<?php echo esc_url( wp_login_url() ); ?>">Login</a> |
      <a href="<?php echo esc_url( wp_registration_url() ); ?>">Register</a>
    <?php endif; ?>
  </div>

  <?php get_template_part('template-parts/header/site-navigation'); ?>
</header>
