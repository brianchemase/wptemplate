<?php
/**
 * Template Name: Register Page
 * Template Post Type: page
 */
defined('ABSPATH') || exit;

// Custom header without UA notice strip for cleaner auth page feel
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class('page-register'); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php _e('Skip to form', 'kenya-child'); ?></a>
<main id="main-content" tabindex="-1">
  <?php echo do_shortcode('[kenya_registration_form]'); ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
