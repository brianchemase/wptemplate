<?php
/**
 * Template Name: Contact Page
 * Template Post Type: page
 */
defined('ABSPATH') || exit;
get_header();
?>

<div class="page-header">
  <div class="container">
    <p class="page-header__eyebrow"><?php _e('Reach Out', 'kenya-child'); ?></p>
    <h1 class="page-header__title"><?php _e('Contact Us', 'kenya-child'); ?></h1>
    <p class="page-header__sub"><?php _e('We\'d love to hear from you. International email addresses are welcome.', 'kenya-child'); ?></p>
  </div>
</div>

<section class="contact-section section-pad">
  <div class="container">
    <div class="contact-grid">

      <!-- Contact Info -->
      <div class="contact-info" data-animate>
        <span class="section-eyebrow"><?php _e('Get in Touch', 'kenya-child'); ?></span>
        <h2 class="section-title"><?php _e('How to Reach Us', 'kenya-child'); ?></h2>
        <p class="section-lead">
          <?php _e('Use the form to send us a message, or reach us directly. We accept emails in all international formats.', 'kenya-child'); ?>
        </p>

        <div class="contact-info__item">
          <div class="contact-info__icon" aria-hidden="true">📧</div>
          <div>
            <p class="contact-info__label"><?php _e('Email', 'kenya-child'); ?></p>
            <p class="contact-info__value">
              <a href="mailto:<?php echo esc_attr(get_option('admin_email')); ?>">
                <?php echo esc_html(get_option('admin_email')); ?>
              </a>
            </p>
          </div>
        </div>

        <div class="contact-info__item">
          <div class="contact-info__icon" aria-hidden="true">📍</div>
          <div>
            <p class="contact-info__label"><?php _e('Location', 'kenya-child'); ?></p>
            <p class="contact-info__value"><?php _e('Nairobi, Kenya', 'kenya-child'); ?></p>
          </div>
        </div>

        <div class="contact-info__item">
          <div class="contact-info__icon" aria-hidden="true">🌐</div>
          <div>
            <p class="contact-info__label"><?php _e('Universal Acceptance', 'kenya-child'); ?></p>
            <p class="contact-info__value" style="font-size:0.875rem;">
              <?php _e('We accept international email addresses (e.g. user@مثال.إختبار, 用户@例子.广告) and all new TLDs.', 'kenya-child'); ?>
            </p>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div data-animate>
        <?php echo do_shortcode('[kenya_contact_form]'); ?>
      </div>

    </div>
  </div>
</section>

<?php get_footer(); ?>
