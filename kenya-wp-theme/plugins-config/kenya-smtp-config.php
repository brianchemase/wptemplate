<?php
/**
 * Plugin Name: Kenya SMTP Configuration
 * Description: Configures WP Mail SMTP plugin for reliable email delivery. Edit the constants below with your SMTP credentials.
 * Version: 1.0
 * Author: Kenya Theme
 * Text Domain: kenya-smtp
 */

defined('ABSPATH') || exit;

/**
 * SMTP CONFIGURATION
 * ─────────────────────────────────────────────────────────────
 * Fill in your SMTP provider details below.
 *
 * Popular providers:
 *   Gmail SMTP:      smtp.gmail.com, port 587, TLS
 *   Brevo (Sendinblue): smtp-relay.brevo.com, port 587, TLS
 *   Mailgun SMTP:    smtp.mailgun.org, port 587, TLS
 *   SendGrid SMTP:   smtp.sendgrid.net, port 587, TLS
 *   Hostinger SMTP:  smtp.hostinger.com, port 587, TLS
 * ─────────────────────────────────────────────────────────────
 */
define('KENYA_SMTP_HOST',       getenv('SMTP_HOST')     ?: 'smtp.gmail.com');
define('KENYA_SMTP_PORT',       getenv('SMTP_PORT')     ?: '587');
define('KENYA_SMTP_ENCRYPTION', getenv('SMTP_ENC')      ?: 'tls');    // tls or ssl
define('KENYA_SMTP_USERNAME',   getenv('SMTP_USER')     ?: '');       // Your SMTP username/email
define('KENYA_SMTP_PASSWORD',   getenv('SMTP_PASS')     ?: '');       // Your SMTP password/app key
define('KENYA_SMTP_FROM_EMAIL', getenv('SMTP_FROM')     ?: get_option('admin_email'));
define('KENYA_SMTP_FROM_NAME',  getenv('SMTP_FROM_NAME') ?: get_bloginfo('name'));

/**
 * Hook into WordPress PHPMailer to set SMTP credentials.
 * This works independently of any SMTP plugin — as a fallback.
 */
add_action('phpmailer_init', function ($phpmailer) {

    // Only configure if credentials are set
    if (!KENYA_SMTP_HOST || !KENYA_SMTP_USERNAME) {
        return;
    }

    $phpmailer->isSMTP();
    $phpmailer->Host        = KENYA_SMTP_HOST;
    $phpmailer->SMTPAuth    = true;
    $phpmailer->Port        = (int) KENYA_SMTP_PORT;
    $phpmailer->Username    = KENYA_SMTP_USERNAME;
    $phpmailer->Password    = KENYA_SMTP_PASSWORD;
    $phpmailer->SMTPSecure  = (KENYA_SMTP_ENCRYPTION === 'ssl') ? 'ssl' : 'tls';
    $phpmailer->From        = KENYA_SMTP_FROM_EMAIL;
    $phpmailer->FromName    = KENYA_SMTP_FROM_NAME;

    // UA: Ensure UTF-8 encoding for international email addresses
    $phpmailer->CharSet     = 'UTF-8';
    $phpmailer->Encoding    = 'base64';

    // Set Reply-To
    $phpmailer->addReplyTo(KENYA_SMTP_FROM_EMAIL, KENYA_SMTP_FROM_NAME);

}, 10, 1);

/**
 * Ensure From email is always set correctly
 */
add_filter('wp_mail_from',      fn() => KENYA_SMTP_FROM_EMAIL);
add_filter('wp_mail_from_name', fn() => KENYA_SMTP_FROM_NAME);

/**
 * Set email content type to HTML by default for our custom emails
 */
add_filter('wp_mail_content_type', function () {
    // Only return HTML if the global flag is set
    return defined('KENYA_MAIL_HTML') && KENYA_MAIL_HTML ? 'text/html' : 'text/plain';
});

/**
 * Utility: send a test email to the admin address
 * Trigger by visiting: yoursite.com/?kenya_smtp_test=1 (admin only)
 */
add_action('init', function () {
    if (!isset($_GET['kenya_smtp_test']) || !current_user_can('administrator')) {
        return;
    }
    define('KENYA_MAIL_HTML', true);
    $result = wp_mail(
        get_option('admin_email'),
        'SMTP Test — ' . get_bloginfo('name'),
        '<h1 style="color:#006600">✓ SMTP is working!</h1><p>This test email confirms your SMTP configuration is correctly set up.</p>',
        ['Content-Type: text/html; charset=UTF-8']
    );
    wp_die($result ? '✅ Test email sent successfully to ' . get_option('admin_email') : '❌ Failed to send test email. Check your SMTP credentials.');
});
