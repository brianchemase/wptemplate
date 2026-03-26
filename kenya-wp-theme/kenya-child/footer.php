<?php
/**
 * Footer Template — Kenya Professional Child Theme
 */
defined('ABSPATH') || exit;
$site_name = get_bloginfo('name');
$site_desc = get_bloginfo('description');
?>
</main><!-- #main-content -->

<!-- ====================================================
     SITE FOOTER
     ==================================================== -->
<footer class="site-footer" role="contentinfo">

  <!-- Flag stripe accent -->
  <div class="kenya-stripe" aria-hidden="true">
    <span class="kenya-stripe__black"></span>
    <span class="kenya-stripe__white"></span>
    <span class="kenya-stripe__red"></span>
    <span class="kenya-stripe__white"></span>
    <span class="kenya-stripe__green"></span>
    <span class="kenya-stripe__white"></span>
    <span class="kenya-stripe__black"></span>
  </div>

  <div class="container">
    <div class="footer-top">

      <!-- Brand column -->
      <div class="footer-brand">
        <?php echo kenya_logo_html(); ?>
        <p><?php echo esc_html($site_desc ?: 'Building a better, more connected Kenya through professional digital services.'); ?></p>
        <div class="social-links" aria-label="<?php esc_attr_e('Social media links', 'kenya-child'); ?>">
          <a href="#" class="social-link" aria-label="Facebook" title="Facebook">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="#" class="social-link" aria-label="Twitter / X" title="Twitter">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
          </a>
          <a href="#" class="social-link" aria-label="LinkedIn" title="LinkedIn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
          </a>
          <a href="#" class="social-link" aria-label="Instagram" title="Instagram">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path fill="var(--color-black)" d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line stroke="var(--color-black)" x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
        </div>
      </div>

      <!-- Quick links -->
      <div class="footer-col">
        <h3 class="footer-col__title"><?php _e('Quick Links', 'kenya-child'); ?></h3>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'kenya-child'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/about')); ?>"><?php _e('About Us', 'kenya-child'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/contact')); ?>"><?php _e('Contact', 'kenya-child'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/register')); ?>"><?php _e('Register', 'kenya-child'); ?></a></li>
          <li><a href="<?php echo esc_url(wp_login_url()); ?>"><?php _e('Login', 'kenya-child'); ?></a></li>
        </ul>
      </div>

      <!-- Resources -->
      <div class="footer-col">
        <h3 class="footer-col__title"><?php _e('Resources', 'kenya-child'); ?></h3>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>"><?php _e('Privacy Policy', 'kenya-child'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/terms')); ?>"><?php _e('Terms & Conditions', 'kenya-child'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/cookie-policy')); ?>"><?php _e('Cookie Policy', 'kenya-child'); ?></a></li>
          <li><a href="<?php echo esc_url(home_url('/accessibility')); ?>"><?php _e('Accessibility', 'kenya-child'); ?></a></li>
        </ul>
      </div>

      <!-- Contact info -->
      <div class="footer-col">
        <h3 class="footer-col__title"><?php _e('Contact Us', 'kenya-child'); ?></h3>
        <ul class="footer-links">
          <li>
            <a href="mailto:<?php echo esc_attr(get_option('admin_email')); ?>">
              <?php echo esc_html(get_option('admin_email')); ?>
            </a>
          </li>
          <li><?php _e('Nairobi, Kenya', 'kenya-child'); ?></li>
          <li>
            <span style="color:rgba(255,255,255,0.35);font-size:0.8rem;">
              <?php _e('International email accepted', 'kenya-child'); ?>
            </span>
          </li>
        </ul>
      </div>

    </div><!-- .footer-top -->

    <!-- Footer bottom bar -->
    <div class="footer-bottom">
      <p>
        &copy; <?php echo esc_html(date('Y')); ?>
        <?php echo esc_html($site_name); ?>.
        <?php _e('All rights reserved.', 'kenya-child'); ?>
      </p>
      <ul class="footer-legal-links">
        <li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>"><?php _e('Privacy', 'kenya-child'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/terms')); ?>"><?php _e('Terms', 'kenya-child'); ?></a></li>
        <li>
          <span style="color:rgba(255,255,255,0.25);">
            <?php printf(__('Built with %s', 'kenya-child'), '<span style="color:var(--color-red)">&#9829;</span> WordPress'); ?>
          </span>
        </li>
      </ul>
    </div>

  </div><!-- .container -->
</footer>

<!-- Back to top -->
<a id="back-to-top" class="back-to-top" href="#main-content" aria-label="<?php esc_attr_e('Back to top', 'kenya-child'); ?>" title="<?php esc_attr_e('Back to top', 'kenya-child'); ?>">
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <polyline points="18 15 12 9 6 15"></polyline>
  </svg>
</a>

<?php wp_footer(); ?>
</body>
</html>
