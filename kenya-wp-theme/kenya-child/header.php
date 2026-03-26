<?php
/**
 * Header Template — Kenya Professional Child Theme
 */
defined('ABSPATH') || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <!-- UA: Support international scripts in browser encoding -->
  <meta name="format-detection" content="telephone=no">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip link for accessibility -->
<a class="skip-link" href="#main-content"><?php _e('Skip to main content', 'kenya-child'); ?></a>

<!-- Universal Acceptance Notice -->
<div class="ua-notice" role="banner" aria-label="<?php esc_attr_e('Universal Acceptance notice', 'kenya-child'); ?>">
  <?php _e('🌍 This website supports international email addresses and new domain extensions — Universal Acceptance compliant.', 'kenya-child'); ?>
</div>

<!-- ====================================================
     SITE HEADER
     ==================================================== -->
<header class="site-header" role="banner">
  <div class="site-header__inner">

    <!-- Logo -->
    <?php echo kenya_logo_html(); ?>

    <!-- Primary Navigation -->
    <nav id="primary-nav" class="primary-nav" role="navigation" aria-label="<?php esc_attr_e('Primary navigation', 'kenya-child'); ?>">
      <?php
      wp_nav_menu([
        'theme_location'  => 'primary',
        'container'       => false,
        'walker'          => new Kenya_Nav_Walker(),
        'fallback_cb'     => function() {
          // Fallback hardcoded menu
          echo '<ul>';
          $pages = ['Home' => home_url('/'), 'About' => home_url('/about'), 'Contact' => home_url('/contact')];
          foreach ($pages as $label => $url) {
            echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
          }
          echo '</ul>';
        },
      ]);
      ?>
      <div class="nav-cta">
        <a href="<?php echo esc_url(home_url('/register')); ?>" class="btn btn--primary">
          <?php _e('Register', 'kenya-child'); ?>
        </a>
      </div>
    </nav>

    <!-- Mobile Toggle -->
    <button
      id="nav-toggle"
      class="nav-toggle"
      aria-controls="primary-nav"
      aria-expanded="false"
      aria-label="<?php esc_attr_e('Open navigation menu', 'kenya-child'); ?>"
    >
      <span></span>
      <span></span>
      <span></span>
    </button>

  </div>
</header>

<!-- Main Content -->
<main id="main-content" tabindex="-1">
