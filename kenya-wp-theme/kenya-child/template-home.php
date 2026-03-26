<?php
/**
 * Template Name: Home Page
 * Template Post Type: page
 *
 * Kenya Professional Child Theme — Home template
 */
defined('ABSPATH') || exit;
get_header();
$site_name = get_bloginfo('name');
$site_desc = get_bloginfo('description');
?>

<!-- ====================================================
     HERO SECTION
     ==================================================== -->
<section class="hero" aria-label="<?php esc_attr_e('Site introduction', 'kenya-child'); ?>">
  <div class="hero__bg" aria-hidden="true"></div>
  <div class="hero__shield" aria-hidden="true"></div>
  <div class="hero__stripes" aria-hidden="true">
    <span></span><span></span><span></span><span></span><span></span>
  </div>

  <div class="hero__content">
    <div class="hero__badge">
      <span><?php _e('Proudly Kenyan · Globally Connected', 'kenya-child'); ?></span>
    </div>

    <h1 class="hero__title">
      <?php _e('Welcome to', 'kenya-child'); ?><br>
      <em><?php echo esc_html($site_name); ?></em>
    </h1>

    <p class="hero__subtitle">
      <?php echo esc_html($site_desc ?: __('A modern, professional digital platform serving Kenya and the world. We embrace Universal Acceptance standards — everyone belongs here, regardless of language or domain extension.', 'kenya-child')); ?>
    </p>

    <div class="hero__actions">
      <a href="<?php echo esc_url(home_url('/register')); ?>" class="btn btn--primary">
        <?php _e('Get Started', 'kenya-child'); ?>
      </a>
      <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn--ghost">
        <?php _e('Learn More', 'kenya-child'); ?>
      </a>
    </div>
  </div>

  <div class="hero__stats" aria-label="<?php esc_attr_e('Key statistics', 'kenya-child'); ?>">
    <div class="stat">
      <div class="stat__number">UA</div>
      <div class="stat__label"><?php _e('Compliant', 'kenya-child'); ?></div>
    </div>
    <div class="stat">
      <div class="stat__number">100%</div>
      <div class="stat__label"><?php _e('Responsive', 'kenya-child'); ?></div>
    </div>
    <div class="stat">
      <div class="stat__number">🇰🇪</div>
      <div class="stat__label"><?php _e('Kenyan Owned', 'kenya-child'); ?></div>
    </div>
  </div>
</section>

<!-- ====================================================
     FEATURES STRIP
     ==================================================== -->
<div class="features-strip" aria-label="<?php esc_attr_e('Key features', 'kenya-child'); ?>">
  <div class="container">
    <div class="features-strip__inner">
      <div class="feature-item">
        <span class="feature-item__icon" aria-hidden="true">🌍</span>
        <?php _e('Universal Acceptance', 'kenya-child'); ?>
      </div>
      <div class="feature-item">
        <span class="feature-item__icon" aria-hidden="true">🔒</span>
        <?php _e('Secure & Hardened', 'kenya-child'); ?>
      </div>
      <div class="feature-item">
        <span class="feature-item__icon" aria-hidden="true">📱</span>
        <?php _e('Mobile First Design', 'kenya-child'); ?>
      </div>
      <div class="feature-item">
        <span class="feature-item__icon" aria-hidden="true">⚡</span>
        <?php _e('Performance Optimized', 'kenya-child'); ?>
      </div>
      <div class="feature-item">
        <span class="feature-item__icon" aria-hidden="true">♿</span>
        <?php _e('Accessible to All', 'kenya-child'); ?>
      </div>
    </div>
  </div>
</div>

<!-- ====================================================
     ABOUT / VALUES SECTION
     ==================================================== -->
<section class="about-section section-pad" aria-labelledby="about-heading">
  <div class="container">
    <div class="two-col">
      <div class="two-col__content" data-animate>
        <span class="section-eyebrow"><?php _e('Who We Are', 'kenya-child'); ?></span>
        <h2 class="section-title" id="about-heading">
          <?php _e('Built for Kenya,<br><span>Open to the World</span>', 'kenya-child'); ?>
        </h2>
        <p class="section-lead">
          <?php _e('We are a forward-thinking digital platform dedicated to serving Kenyan communities while embracing global connectivity. Our platform is designed to be inclusive, accessible, and compliant with international standards.', 'kenya-child'); ?>
        </p>
        <a href="<?php echo esc_url(home_url('/about')); ?>" class="btn btn--secondary">
          <?php _e('Our Story', 'kenya-child'); ?>
        </a>
      </div>
      <div class="two-col__visual" data-animate>
        <div class="visual-placeholder" role="img" aria-label="<?php esc_attr_e('Team working together', 'kenya-child'); ?>">
          <span class="icon" aria-hidden="true">🇰🇪</span>
          <span><?php _e('Kenya — Connected to the World', 'kenya-child'); ?></span>
        </div>
      </div>
    </div>

    <!-- Value Cards -->
    <div class="values-grid" style="margin-top:var(--space-3xl);">
      <div class="value-card" data-animate>
        <div class="value-card__icon" aria-hidden="true">🌐</div>
        <h3 class="value-card__title"><?php _e('Universal Acceptance', 'kenya-child'); ?></h3>
        <p class="value-card__text"><?php _e('We accept all valid email addresses and domain names — including internationalized formats, Swahili scripts, Arabic, and new TLDs like .africa.', 'kenya-child'); ?></p>
      </div>
      <div class="value-card" data-animate>
        <div class="value-card__icon" aria-hidden="true">🔐</div>
        <h3 class="value-card__title"><?php _e('Security First', 'kenya-child'); ?></h3>
        <p class="value-card__text"><?php _e('Our platform is hardened with industry best practices — limited login attempts, disabled XML-RPC, secure headers, and more.', 'kenya-child'); ?></p>
      </div>
      <div class="value-card" data-animate>
        <div class="value-card__icon" aria-hidden="true">🤝</div>
        <h3 class="value-card__title"><?php _e('Community Driven', 'kenya-child'); ?></h3>
        <p class="value-card__text"><?php _e('Built to serve Kenyan communities and the diaspora with tools that respect local culture, language, and identity.', 'kenya-child'); ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ====================================================
     SERVICES SECTION
     ==================================================== -->
<section class="services-section section-pad" aria-labelledby="services-heading">
  <div class="container">
    <div style="text-align:center; max-width:600px; margin:0 auto var(--space-2xl);">
      <span class="section-eyebrow" style="color:var(--color-red-light);"><?php _e('What We Offer', 'kenya-child'); ?></span>
      <h2 class="section-title" id="services-heading" style="color:var(--color-white);">
        <?php _e('Our Services', 'kenya-child'); ?>
      </h2>
    </div>
    <div class="services-grid">
      <div class="service-card" data-animate>
        <div class="service-card__number">01</div>
        <h3 class="service-card__title"><?php _e('Digital Platform', 'kenya-child'); ?></h3>
        <p class="service-card__text"><?php _e('A robust, scalable digital infrastructure built for Kenyan businesses and organisations.', 'kenya-child'); ?></p>
      </div>
      <div class="service-card" data-animate>
        <div class="service-card__number">02</div>
        <h3 class="service-card__title"><?php _e('Community Registration', 'kenya-child'); ?></h3>
        <p class="service-card__text"><?php _e('Simple, inclusive sign-up that works for everyone — from Nairobi to the diaspora in any part of the world.', 'kenya-child'); ?></p>
      </div>
      <div class="service-card" data-animate>
        <div class="service-card__number">03</div>
        <h3 class="service-card__title"><?php _e('Secure Communications', 'kenya-child'); ?></h3>
        <p class="service-card__text"><?php _e('Encrypted, reliable email notifications and communications with full international support.', 'kenya-child'); ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ====================================================
     CTA BAND
     ==================================================== -->
<section class="cta-band" aria-labelledby="cta-heading">
  <div class="container">
    <h2 class="cta-band__title" id="cta-heading">
      <?php _e('Ready to Join Our Community?', 'kenya-child'); ?>
    </h2>
    <p class="cta-band__text">
      <?php _e('Register today — international email addresses and all new domain extensions are welcome.', 'kenya-child'); ?>
    </p>
    <a href="<?php echo esc_url(home_url('/register')); ?>" class="btn btn--primary">
      <?php _e('Create Your Account', 'kenya-child'); ?>
    </a>
    &nbsp;
    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn--ghost">
      <?php _e('Get in Touch', 'kenya-child'); ?>
    </a>
  </div>
</section>

<?php get_footer(); ?>
