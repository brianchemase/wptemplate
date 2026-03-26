<?php
/**
 * Template Name: About Page
 * Template Post Type: page
 */
defined('ABSPATH') || exit;
get_header();
?>

<div class="page-header">
  <div class="container">
    <p class="page-header__eyebrow"><?php _e('Our Story', 'kenya-child'); ?></p>
    <h1 class="page-header__title"><?php _e('About Us', 'kenya-child'); ?></h1>
    <p class="page-header__sub"><?php _e('Proudly Kenyan, globally connected.', 'kenya-child'); ?></p>
  </div>
</div>

<section class="about-section section-pad">
  <div class="container">
    <div class="two-col">
      <div class="two-col__content" data-animate>
        <span class="section-eyebrow"><?php _e('Our Mission', 'kenya-child'); ?></span>
        <h2 class="section-title">
          <?php _e('Who We Are', 'kenya-child'); ?>
        </h2>
        <p class="section-lead">
          <?php _e('We are a modern digital platform rooted in Kenyan values — community, integrity, and excellence. We believe in a connected Africa and an inclusive internet where every person, every language, and every domain extension is equally welcome.', 'kenya-child'); ?>
        </p>
        <p style="color:var(--color-gray-600); line-height:1.8;">
          <?php _e('Our platform adheres to Universal Acceptance standards, ensuring that users with internationalized email addresses (such as those using Arabic, Swahili, or other non-Latin scripts) can register and interact without barriers.', 'kenya-child'); ?>
        </p>
        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--secondary" style="margin-top:var(--space-lg);">
          <?php _e('Contact Us', 'kenya-child'); ?>
        </a>
      </div>
      <div class="two-col__visual" data-animate>
        <div class="visual-placeholder">
          <span class="icon">🏔️</span>
          <span><?php _e('Mt. Kenya — Our inspiration', 'kenya-child'); ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="services-section section-pad">
  <div class="container">
    <div style="text-align:center; max-width:560px; margin:0 auto var(--space-2xl);">
      <span class="section-eyebrow" style="color:var(--color-red-light);"><?php _e('Our Values', 'kenya-child'); ?></span>
      <h2 class="section-title" style="color:var(--color-white);"><?php _e('What Drives Us', 'kenya-child'); ?></h2>
    </div>
    <div class="services-grid">
      <div class="service-card" data-animate>
        <div class="service-card__number">🦁</div>
        <h3 class="service-card__title"><?php _e('Boldness', 'kenya-child'); ?></h3>
        <p class="service-card__text"><?php _e('We take on challenges head-on, building solutions that last.', 'kenya-child'); ?></p>
      </div>
      <div class="service-card" data-animate>
        <div class="service-card__number">🌿</div>
        <h3 class="service-card__title"><?php _e('Growth', 'kenya-child'); ?></h3>
        <p class="service-card__text"><?php _e('We grow with our community, learning and improving every day.', 'kenya-child'); ?></p>
      </div>
      <div class="service-card" data-animate>
        <div class="service-card__number">🤝</div>
        <h3 class="service-card__title"><?php _e('Ubuntu', 'kenya-child'); ?></h3>
        <p class="service-card__text"><?php _e('"I am because we are" — community is at the heart of everything we do.', 'kenya-child'); ?></p>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
