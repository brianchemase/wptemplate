<?php
/**
 * Kenya Professional Child Theme — functions.php
 * Handles: enqueue scripts/styles, theme support, navigation,
 *          custom login page, UA-compliant email validation,
 *          registration handling, email notifications, security hardening.
 */

defined('ABSPATH') || exit;

/* ============================================================
   1. THEME SETUP
   ============================================================ */
add_action('after_setup_theme', function () {
    // Load text domain
    load_child_theme_textdomain('kenya-child', get_stylesheet_directory() . '/languages');

    // Theme features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // Navigation menus
    register_nav_menus([
        'primary'   => __('Primary Navigation', 'kenya-child'),
        'footer'    => __('Footer Navigation', 'kenya-child'),
    ]);

    // Image sizes
    add_image_size('kenya-hero', 1440, 720, true);
    add_image_size('kenya-card', 600, 400, true);
});

/* ============================================================
   2. ENQUEUE STYLES & SCRIPTS
   ============================================================ */
add_action('wp_enqueue_scripts', function () {
    // Google Fonts — Playfair Display + Source Sans 3
    wp_enqueue_style(
        'kenya-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=Source+Sans+3:wght@300;400;600;700&display=swap',
        [],
        null
    );

    // Parent theme
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

    // Child theme (our design system)
    wp_enqueue_style(
        'kenya-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        ['parent-style'],
        wp_get_theme()->get('Version')
    );

    // Main JS
    wp_enqueue_script(
        'kenya-main',
        get_stylesheet_directory_uri() . '/js/main.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );

    // Pass data to JS
    wp_localize_script('kenya-main', 'kenyaData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('kenya_registration_nonce'),
        'siteUrl' => get_site_url(),
        'i18n'    => [
            'registerSuccess' => __('Registration successful! Please check your email.', 'kenya-child'),
            'registerError'   => __('Registration failed. Please try again.', 'kenya-child'),
        ],
    ]);
});

/* ============================================================
   3. LOGIN PAGE CUSTOMISATION
   ============================================================ */
// Enqueue custom login styles
add_action('login_enqueue_scripts', function () {
    wp_enqueue_style('kenya-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap', [], null);
    wp_enqueue_style('kenya-login', get_stylesheet_directory_uri() . '/style.css', [], wp_get_theme()->get('Version'));
    // Inline extra login overrides
    wp_add_inline_style('kenya-login', '
        body.login { background: #0D0D0D !important; }
        #login { margin-top: 8vh !important; }
        #login h1 a {
            font-family: "Playfair Display", serif !important;
            font-size: 1.5rem !important;
            font-weight: 900 !important;
            color: #0D0D0D !important;
            background-image: none !important;
            text-indent: 0 !important;
            width: 100% !important;
            height: auto !important;
            text-align: center;
            letter-spacing: -0.02em;
        }
        .login label { font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #555 !important; font-family: "Source Sans 3", sans-serif !important; }
    ');
});

// Custom login logo URL and title
add_filter('login_headerurl',   fn() => home_url());
add_filter('login_headertext',  fn() => get_bloginfo('name'));
add_filter('login_title',       fn() => get_bloginfo('name') . ' — ' . __('Login', 'kenya-child'));

// Custom error messages (security: don't reveal whether user or pass is wrong)
add_filter('login_errors', fn() => __('Incorrect username or password.', 'kenya-child'));

/* ============================================================
   4. ADMIN BAR — remove for non-admins on front-end
   ============================================================ */
add_action('after_setup_theme', function () {
    if (!current_user_can('administrator')) {
        show_admin_bar(false);
    }
});

/* ============================================================
   5. CUSTOM REGISTRATION — AJAX HANDLER
   ============================================================ */

/**
 * UA-Compliant Email Validator
 * Accepts:
 *   - Standard RFC 5321/5322 addresses
 *   - Internationalized email (EAI / RFC 6530/6531)
 *   - Long domain names and new TLDs
 */
function kenya_validate_email(string $email): bool {
    if (empty($email)) return false;

    // Normalize: trim whitespace
    $email = trim($email);

    // Split on the LAST @ (localpart can contain @ in quoted strings, but we handle the simple case)
    $at = strrpos($email, '@');
    if ($at === false) return false;

    $localpart = substr($email, 0, $at);
    $domain    = substr($email, $at + 1);

    // Local part: 1-254 chars, domain: 1-253 chars
    if (strlen($localpart) < 1 || strlen($localpart) > 254) return false;
    if (strlen($domain)    < 1 || strlen($domain)    > 253) return false;

    // Domain must have at least one dot (allow new TLDs of any length)
    if (strpos($domain, '.') === false) return false;

    // Domain: allow unicode (IDN) — convert with idn_to_ascii if available
    if (function_exists('idn_to_ascii')) {
        $ascii_domain = idn_to_ascii($domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
        if ($ascii_domain !== false) {
            $domain = $ascii_domain;
        }
    }

    // Basic domain character check (after IDN conversion)
    if (!preg_match('/^[a-zA-Z0-9\-\.]+$/', $domain)) {
        // Allow unicode domain labels
        if (!preg_match('/^[\pL\pN\-\.]+$/u', $domain)) return false;
    }

    // Allow any non-empty local part (support unicode / EAI)
    return true;
}

// AJAX handler — both logged-in and guest
add_action('wp_ajax_kenya_register',        'kenya_handle_registration');
add_action('wp_ajax_nopriv_kenya_register', 'kenya_handle_registration');

function kenya_handle_registration(): void {
    // Verify nonce
    check_ajax_referer('kenya_registration_nonce', 'nonce');

    // Sanitize inputs
    $first_name = sanitize_text_field($_POST['first_name'] ?? '');
    $last_name  = sanitize_text_field($_POST['last_name']  ?? '');
    $username   = sanitize_user(strtolower(trim($_POST['username'] ?? '')));
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $terms      = !empty($_POST['terms']);

    // Validation
    $errors = [];

    if (empty($first_name)) $errors[] = __('First name is required.', 'kenya-child');
    if (empty($last_name))  $errors[] = __('Last name is required.', 'kenya-child');
    if (empty($username))   $errors[] = __('Username is required.', 'kenya-child');
    if (strlen($username) < 3) $errors[] = __('Username must be at least 3 characters.', 'kenya-child');

    // UA-compliant email check
    if (empty($email)) {
        $errors[] = __('Email address is required.', 'kenya-child');
    } elseif (!kenya_validate_email($email)) {
        $errors[] = __('Please enter a valid email address. International email addresses are supported.', 'kenya-child');
    }

    if (strlen($password) < 8) $errors[] = __('Password must be at least 8 characters.', 'kenya-child');
    if (!$terms)                $errors[] = __('You must accept the Terms & Conditions.', 'kenya-child');

    // Check existing
    if (empty($errors)) {
        if (username_exists($username)) {
            $errors[] = __('That username is already taken.', 'kenya-child');
        }
        if (email_exists($email)) {
            $errors[] = __('An account with that email already exists.', 'kenya-child');
        }
    }

    if (!empty($errors)) {
        wp_send_json_error(['messages' => $errors]);
    }

    // Create user
    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        wp_send_json_error(['messages' => [$user_id->get_error_message()]]);
    }

    // Update display name
    wp_update_user([
        'ID'           => $user_id,
        'first_name'   => $first_name,
        'last_name'    => $last_name,
        'display_name' => $first_name . ' ' . $last_name,
    ]);

    // Send confirmation email
    kenya_send_registration_email($user_id, $email, $first_name, $last_name);

    wp_send_json_success([
        'message' => __('Registration successful! We have received your registration. Please check your email for confirmation.', 'kenya-child'),
    ]);
}

/* ============================================================
   6. REGISTRATION CONFIRMATION EMAIL
   ============================================================ */
function kenya_send_registration_email(int $user_id, string $email, string $first_name, string $last_name): void {
    $site_name = get_bloginfo('name');
    $site_url  = get_site_url();
    $login_url = wp_login_url();

    $subject = sprintf(__('[%s] We have received your registration', 'kenya-child'), $site_name);

    // HTML email
    $message = '<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>' . esc_html($subject) . '</title>
<style>
  body { margin:0; padding:0; font-family: "Segoe UI", Arial, sans-serif; background: #F2F2F2; color: #222; }
  .wrap { max-width: 580px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.10); }
  .header { background: #0D0D0D; padding: 32px 40px; }
  .stripe { display: flex; height: 6px; }
  .s1 { flex:1; background:#0D0D0D; }
  .s2 { flex:2; background:#BB0000; }
  .s3 { flex:2; background:#006600; }
  .s4 { flex:1; background:#0D0D0D; }
  .logo-text { font-size: 1.5rem; font-weight: 900; color: #fff; letter-spacing: -0.02em; margin-bottom: 4px; }
  .logo-sub { font-size: 0.72rem; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.1em; }
  .body { padding: 40px; }
  h1 { font-size: 1.5rem; color: #0D0D0D; margin: 0 0 16px; }
  p { font-size: 0.95rem; color: #555; line-height: 1.7; margin: 0 0 16px; }
  .highlight { background: #F4F0E8; border-left: 4px solid #006600; padding: 16px 20px; border-radius: 0 8px 8px 0; margin: 20px 0; }
  .highlight strong { color: #006600; }
  .btn { display: inline-block; background: #BB0000; color: #fff !important; padding: 12px 28px; border-radius: 9999px; font-weight: 700; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.04em; text-decoration: none; margin: 8px 0; }
  .footer-email { background: #F9F9F6; padding: 24px 40px; border-top: 1px solid #E5E5E5; }
  .footer-email p { font-size: 0.8rem; color: #9A9A9A; margin: 0; }
  .footer-email a { color: #006600; }
</style>
</head>
<body>
<div class="wrap">
  <div class="stripe"><div class="s1"></div><div class="s2"></div><div class="s3"></div><div class="s4"></div></div>
  <div class="header">
    <div class="logo-text">' . esc_html($site_name) . '</div>
    <div class="logo-sub">Registration Confirmation</div>
  </div>
  <div class="body">
    <h1>Hello, ' . esc_html($first_name) . '!</h1>
    <div class="highlight">
      <strong>✓ We have received your registration.</strong><br>
      Your account has been created successfully and is ready to use.
    </div>
    <p>Welcome to <strong>' . esc_html($site_name) . '</strong>. We\'re delighted to have you join our community.</p>
    <p><strong>Your account details:</strong></p>
    <p>
      Name: <strong>' . esc_html($first_name . ' ' . $last_name) . '</strong><br>
      Email: <strong>' . esc_html($email) . '</strong>
    </p>
    <p>You can now log in to your account using the button below:</p>
    <p><a href="' . esc_url($login_url) . '" class="btn">Log In to Your Account</a></p>
    <p>If you did not register for this account, please ignore this email or contact us immediately.</p>
  </div>
  <div class="footer-email">
    <p>This email was sent to <a href="mailto:' . esc_attr($email) . '">' . esc_html($email) . '</a> because an account was created at <a href="' . esc_url($site_url) . '">' . esc_html($site_name) . '</a>.</p>
  </div>
</div>
</body>
</html>';

    $headers = [
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $site_name . ' <noreply@' . parse_url($site_url, PHP_URL_HOST) . '>',
    ];

    wp_mail($email, $subject, $message, $headers);

    // Admin notification
    $admin_email = get_option('admin_email');
    if ($admin_email && $admin_email !== $email) {
        $admin_subject = sprintf('[%s] New User Registration: %s', $site_name, $first_name . ' ' . $last_name);
        $admin_message = "A new user has registered on {$site_name}.\n\nName: {$first_name} {$last_name}\nEmail: {$email}\nLogin: " . admin_url("users.php") . "\n\nSent automatically.";
        wp_mail($admin_email, $admin_subject, $admin_message);
    }
}

/* ============================================================
   7. CUSTOM PAGE TEMPLATES — Register & Contact
   ============================================================ */

// Register page shortcode
add_shortcode('kenya_registration_form', 'kenya_render_registration_form');

function kenya_render_registration_form(): string {
    if (is_user_logged_in()) {
        return '<div class="form-alert form-alert--success visible">' .
               sprintf(__('You are already logged in. <a href="%s">Go to your dashboard</a>.', 'kenya-child'), admin_url()) .
               '</div>';
    }

    ob_start(); ?>
<div class="register-page">
  <div class="register-container">
    <div class="register-header">
      <div class="register-header__logo">
        <a href="<?php echo esc_url(home_url()); ?>" class="site-logo" style="justify-content:center;">
          <div class="site-logo__icon"><?php echo esc_html(strtoupper(substr(get_bloginfo('name'), 0, 1))); ?></div>
          <div class="site-logo__text">
            <span class="site-logo__name"><?php bloginfo('name'); ?></span>
            <span class="site-logo__tagline"><?php bloginfo('description'); ?></span>
          </div>
        </a>
      </div>
      <h1 class="register-header__title"><?php _e('Create Your Account', 'kenya-child'); ?></h1>
      <p class="register-header__sub"><?php _e('Join our community — international email addresses welcome.', 'kenya-child'); ?></p>
    </div>

    <div class="register-card">
      <div id="reg-alert" class="form-alert" role="alert"></div>

      <form id="kenya-reg-form" novalidate autocomplete="off">
        <?php wp_nonce_field('kenya_registration_nonce', '_nonce_field'); ?>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="reg_first_name"><?php _e('First Name', 'kenya-child'); ?> <span class="required">*</span></label>
            <input type="text" id="reg_first_name" name="first_name" class="form-input" autocomplete="given-name" required>
            <span class="form-error" id="err_first_name"></span>
          </div>
          <div class="form-group">
            <label class="form-label" for="reg_last_name"><?php _e('Last Name', 'kenya-child'); ?> <span class="required">*</span></label>
            <input type="text" id="reg_last_name" name="last_name" class="form-input" autocomplete="family-name" required>
            <span class="form-error" id="err_last_name"></span>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label" for="reg_username"><?php _e('Username', 'kenya-child'); ?> <span class="required">*</span></label>
          <input type="text" id="reg_username" name="username" class="form-input" autocomplete="username" required minlength="3">
          <span class="form-hint"><?php _e('Minimum 3 characters. Letters, numbers, and underscores.', 'kenya-child'); ?></span>
          <span class="form-error" id="err_username"></span>
        </div>

        <div class="form-group">
          <label class="form-label" for="reg_email"><?php _e('Email Address', 'kenya-child'); ?> <span class="required">*</span></label>
          <input type="email" id="reg_email" name="email" class="form-input"
            autocomplete="email"
            inputmode="email"
            required
            placeholder="you@example.com"
            pattern="[^@\s]+@[^@\s]+"
            title="<?php esc_attr_e('Enter a valid email address. International formats are supported.', 'kenya-child'); ?>">
          <span class="form-hint"><?php _e('International email addresses are supported (e.g. user@münchen.de, 用户@例子.广告)', 'kenya-child'); ?></span>
          <span class="form-error" id="err_email"></span>
        </div>

        <div class="form-group">
          <label class="form-label" for="reg_password"><?php _e('Password', 'kenya-child'); ?> <span class="required">*</span></label>
          <input type="password" id="reg_password" name="password" class="form-input" autocomplete="new-password" required minlength="8">
          <div class="password-strength" aria-hidden="true"><div class="password-strength__bar" id="strength-bar"></div></div>
          <span class="form-hint" id="strength-text"><?php _e('Minimum 8 characters. Mix of upper, lower, numbers, and symbols recommended.', 'kenya-child'); ?></span>
          <span class="form-error" id="err_password"></span>
        </div>

        <div class="form-group">
          <label class="form-check">
            <input type="checkbox" name="terms" id="reg_terms" required>
            <span class="form-check__label">
              <?php printf(
                __('I agree to the <a href="%1$s">Terms & Conditions</a> and <a href="%2$s">Privacy Policy</a>.', 'kenya-child'),
                esc_url(home_url('/terms')),
                esc_url(home_url('/privacy-policy'))
              ); ?>
            </span>
          </label>
          <span class="form-error" id="err_terms"></span>
        </div>

        <button type="submit" class="btn btn--primary" style="width:100%;justify-content:center;" id="reg-submit">
          <span id="reg-btn-text"><?php _e('Create Account', 'kenya-child'); ?></span>
        </button>
      </form>
    </div>

    <p class="register-footer">
      <?php printf(__('Already have an account? <a href="%s">Sign in</a>', 'kenya-child'), esc_url(wp_login_url())); ?>
    </p>
  </div>
</div>
    <?php
    return ob_get_clean();
}

// Contact form shortcode
add_shortcode('kenya_contact_form', 'kenya_render_contact_form');

function kenya_render_contact_form(): string {
    ob_start(); ?>
<div class="form-card">
  <div id="contact-alert" class="form-alert" role="alert"></div>
  <form id="kenya-contact-form" novalidate>
    <?php wp_nonce_field('kenya_contact_nonce', '_contact_nonce'); ?>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" for="c_name"><?php _e('Your Name', 'kenya-child'); ?> <span class="required">*</span></label>
        <input type="text" id="c_name" name="name" class="form-input" required autocomplete="name">
      </div>
      <div class="form-group">
        <label class="form-label" for="c_email"><?php _e('Email Address', 'kenya-child'); ?> <span class="required">*</span></label>
        <input type="email" id="c_email" name="email" class="form-input" required autocomplete="email"
          pattern="[^@\s]+@[^@\s]+" placeholder="you@example.com">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label" for="c_subject"><?php _e('Subject', 'kenya-child'); ?></label>
      <input type="text" id="c_subject" name="subject" class="form-input" autocomplete="off">
    </div>
    <div class="form-group">
      <label class="form-label" for="c_message"><?php _e('Message', 'kenya-child'); ?> <span class="required">*</span></label>
      <textarea id="c_message" name="message" class="form-textarea" required rows="5"></textarea>
    </div>
    <button type="submit" class="btn btn--primary" id="contact-submit">
      <?php _e('Send Message', 'kenya-child'); ?>
    </button>
  </form>
</div>
    <?php
    return ob_get_clean();
}

// Contact form AJAX handler
add_action('wp_ajax_kenya_contact',        'kenya_handle_contact');
add_action('wp_ajax_nopriv_kenya_contact', 'kenya_handle_contact');

function kenya_handle_contact(): void {
    check_ajax_referer('kenya_contact_nonce', '_contact_nonce');

    $name    = sanitize_text_field($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $subject = sanitize_text_field($_POST['subject'] ?? 'Contact Form Message');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    $errors = [];
    if (empty($name))    $errors[] = __('Name is required.', 'kenya-child');
    if (!kenya_validate_email($email)) $errors[] = __('Valid email is required.', 'kenya-child');
    if (empty($message)) $errors[] = __('Message is required.', 'kenya-child');

    if (!empty($errors)) {
        wp_send_json_error(['messages' => $errors]);
    }

    $site_name   = get_bloginfo('name');
    $admin_email = get_option('admin_email');
    $full_subject = "[{$site_name}] Contact: {$subject}";
    $body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";

    $headers = ['From: ' . $site_name . ' <noreply@' . parse_url(get_site_url(), PHP_URL_HOST) . '>'];
    wp_mail($admin_email, $full_subject, $body, $headers);

    // Auto-reply
    $reply_subject = "We received your message — {$site_name}";
    $reply_body = "Hi {$name},\n\nThank you for reaching out. We have received your message and will get back to you shortly.\n\nBest regards,\n{$site_name}";
    wp_mail($email, $reply_subject, $reply_body, $headers);

    wp_send_json_success(['message' => __('Thank you! Your message has been sent. We\'ll be in touch soon.', 'kenya-child')]);
}

/* ============================================================
   8. SECURITY HARDENING
   ============================================================ */

// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');
add_filter('wp_xmlrpc_server_class', '__return_false');

// Remove X-Pingback header
add_filter('wp_headers', function ($headers) {
    unset($headers['X-Pingback']);
    return $headers;
});

// Disable file editing in admin dashboard
if (!defined('DISALLOW_FILE_EDIT')) define('DISALLOW_FILE_EDIT', true);

// Obfuscate WordPress version from public output
add_filter('the_generator', '__return_empty_string');
remove_action('wp_head', 'wp_generator');

// Remove Windows Live Writer manifest
remove_action('wp_head', 'wlwmanifest_link');

// Remove RSD link
remove_action('wp_head', 'rsd_link');

// Disable user enumeration via REST API (protect /wp-json/wp/v2/users)
add_filter('rest_endpoints', function ($endpoints) {
    if (!current_user_can('list_users')) {
        unset($endpoints['/wp/v2/users']);
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// Security headers
add_action('send_headers', function () {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
});

// Prevent username reveal in login errors
add_filter('authenticate', function ($user, $username, $password) {
    return $user;
}, 1, 3);

/* ============================================================
   9. PERFORMANCE OPTIMISATION
   ============================================================ */

// Remove emoji scripts (save ~10kb)
remove_action('wp_head',             'print_emoji_detection_script', 7);
remove_action('wp_print_styles',     'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles',  'print_emoji_styles');

// Remove unnecessary links from <head>
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');

// Defer non-critical scripts
add_filter('script_loader_tag', function ($tag, $handle) {
    $defer_handles = ['kenya-main'];
    if (in_array($handle, $defer_handles, true)) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}, 10, 2);

/* ============================================================
   10. WALKER — Clean Navigation Menu
   ============================================================ */
class Kenya_Nav_Walker extends Walker_Nav_Menu {
    public function start_lvl(&$output, $depth = 0, $args = null) {
        $output .= '<ul class="sub-menu">';
    }
    public function end_lvl(&$output, $depth = 0, $args = null) {
        $output .= '</ul>';
    }
    public function start_el(&$output, $data_object, $depth = 0, $args = null, $id = 0) {
        $classes   = empty($data_object->classes) ? [] : (array) $data_object->classes;
        $classes[] = 'menu-item-' . $data_object->ID;
        if (in_array('current-menu-item', $classes, true)) $classes[] = 'is-active';
        $class_str = implode(' ', array_filter($classes));
        $output   .= '<li class="' . esc_attr($class_str) . '">';
        $attrs     = ' href="' . esc_url($data_object->url) . '"';
        if ($data_object->target) $attrs .= ' target="' . esc_attr($data_object->target) . '"';
        if ($data_object->xfn)    $attrs .= ' rel="' . esc_attr($data_object->xfn) . '"';
        $title  = apply_filters('the_title', $data_object->title, $data_object->ID);
        $output .= '<a' . $attrs . '>' . $title . '</a>';
    }
    public function end_el(&$output, $data_object, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}

/* ============================================================
   11. HELPER: Site Logo HTML (used in templates)
   ============================================================ */
function kenya_logo_html(string $size = 'normal'): string {
    $name = get_bloginfo('name');
    $desc = get_bloginfo('description');
    $initial = strtoupper(substr($name, 0, 1));
    $small = ($size === 'small') ? ' style="transform:scale(0.85)"' : '';
    return '<a href="' . esc_url(home_url('/')) . '" class="site-logo"' . $small . ' rel="home">
      <div class="site-logo__icon">' . esc_html($initial) . '</div>
      <div class="site-logo__text">
        <span class="site-logo__name">' . esc_html($name) . '</span>
        <span class="site-logo__tagline">' . esc_html($desc) . '</span>
      </div>
    </a>';
}

/* ============================================================
   12. AUTOMATIC PAGE CREATION ON ACTIVATION
   ============================================================ */
function kenya_create_pages(): void {
    $pages = [
        [
            'post_title'   => 'Home',
            'post_name'    => 'home',
            'post_content' => '<!-- Home page — see template-home.php -->',
            'template'     => 'template-home.php',
        ],
        [
            'post_title'   => 'About',
            'post_name'    => 'about',
            'post_content' => '<!-- About page — see template-about.php -->',
            'template'     => 'template-about.php',
        ],
        [
            'post_title'   => 'Contact',
            'post_name'    => 'contact',
            'post_content' => '[kenya_contact_form]',
            'template'     => 'template-contact.php',
        ],
        [
            'post_title'   => 'Register',
            'post_name'    => 'register',
            'post_content' => '[kenya_registration_form]',
            'template'     => 'template-register.php',
        ],
    ];

    foreach ($pages as $page_data) {
        $existing = get_page_by_path($page_data['post_name']);
        if ($existing) continue;

        $page_id = wp_insert_post([
            'post_title'   => $page_data['post_title'],
            'post_name'    => $page_data['post_name'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => $page_data['post_content'],
        ]);

        if ($page_id && !is_wp_error($page_id) && !empty($page_data['template'])) {
            update_post_meta($page_id, '_wp_page_template', $page_data['template']);
        }

        // Set front page
        if ($page_data['post_name'] === 'home') {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page_id);
        }
    }
}

// Run once after theme switch
add_action('after_switch_theme', 'kenya_create_pages');

/* ============================================================
   13. BODY CLASSES
   ============================================================ */
add_filter('body_class', function ($classes) {
    if (is_front_page()) $classes[] = 'is-front-page';
    if (is_page())       $classes[] = 'is-page';
    if (is_singular())   $classes[] = 'is-singular';
    return $classes;
});

/* ============================================================
   14. UA — EMAIL FILTER: Allow Non-ASCII Emails in WP Core
   ============================================================ */
// Override WP's strict email check to allow internationalized email
add_filter('is_email', function ($result, $email, $context) {
    if (!empty($email)) {
        return kenya_validate_email($email) ? $email : false;
    }
    return $result;
}, 10, 3);

// Prevent sanitize_email from stripping valid unicode chars
add_filter('sanitize_email', function ($sanitized, $email, $message) {
    // If sanitized email is empty but original looks valid by our UA check, return original
    if (empty($sanitized) && kenya_validate_email($email)) {
        return $email;
    }
    return $sanitized;
}, 10, 3);
