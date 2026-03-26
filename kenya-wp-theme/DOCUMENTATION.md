# Kenya Professional WordPress Site
## Complete Setup Documentation

---

## Table of Contents
1. [Overview](#overview)
2. [Files Included](#files-included)
3. [Quick Deploy Guide](#quick-deploy-guide)
4. [Theme Design System](#theme-design-system)
5. [Plugins & Rationale](#plugins--rationale)
6. [Universal Acceptance Configuration](#universal-acceptance-configuration)
7. [Registration & Email Flow](#registration--email-flow)
8. [Security Hardening](#security-hardening)
9. [Performance Optimizations](#performance-optimizations)
10. [SMTP Configuration](#smtp-configuration)
11. [Pages & Navigation](#pages--navigation)
12. [Post-Deploy Checklist](#post-deploy-checklist)

---

## Overview

This is a fully custom WordPress child theme built on **Twenty Twenty-Four**, designed with a Kenyan-inspired color palette (Black, Red, Green, White) and hardened for production use. It is **Universal Acceptance (UA) compliant**, meaning all forms accept internationalized email addresses, non-Latin scripts, and new TLDs.

---

## Files Included

```
kenya-child/
├── style.css              — Full design system (CSS custom properties, all components)
├── functions.php          — Theme setup, security, UA email validator, AJAX handlers
├── header.php             — Site header with flag-stripe, sticky nav, mobile menu
├── footer.php             — Full footer with social links, legal links, back-to-top
├── template-home.php      — Home page (hero, features, values, services, CTA)
├── template-about.php     — About page
├── template-contact.php   — Contact page with form
├── template-register.php  — Registration page (standalone layout)
├── js/
│   └── main.js            — Nav toggle, forms, password strength, animations
└── languages/             — i18n ready

plugins-config/
└── kenya-smtp-config.php  — Drop-in SMTP configuration plugin

setup-scripts/
├── setup-kenya-site.sh    — Bash setup script (WP-CLI)
├── wp-setup.php           — PHP WP-CLI eval-file script
└── .htaccess              — Security + performance Apache rules
```

---

## Quick Deploy Guide

### Method 1: WP-CLI (Recommended)
```bash
# 1. Upload the kenya-child folder to:
#    /wp-content/themes/kenya-child/

# 2. SSH into your server and run:
cd /var/www/html   # (your WordPress root)

# 3. Run the setup script:
bash setup-scripts/setup-kenya-site.sh

# OR run the PHP setup directly:
wp eval-file setup-scripts/wp-setup.php

# 4. Activate theme:
wp theme activate kenya-child
```

### Method 2: WordPress Admin (Manual)
1. Zip the `kenya-child` folder
2. Go to **WP Admin → Appearance → Themes → Add New → Upload Theme**
3. Upload and activate `kenya-child.zip`
4. Go to **Appearance → Menus** — create a Primary Menu with all pages
5. Go to **Settings → Reading** — set front page to "Home"

### Method 3: File Manager / FTP
1. Upload `kenya-child/` to `/wp-content/themes/`
2. Upload `plugins-config/kenya-smtp-config.php` to `/wp-content/plugins/`
3. Copy `.htaccess` content to your WordPress root `.htaccess`
4. Follow steps 2–5 in Method 2

---

## Theme Design System

### Color Palette (Kenyan Flag Inspired)

| Variable              | Color     | Hex       | Usage                          |
|-----------------------|-----------|-----------|--------------------------------|
| `--color-black`       | Black     | `#0D0D0D` | Header, hero, footer, text     |
| `--color-red`         | Red       | `#BB0000` | CTAs, accents, error states    |
| `--color-red-light`   | Light Red | `#E53030` | Hover states                   |
| `--color-green`       | Green     | `#006600` | Links, success, secondary CTA  |
| `--color-green-light` | Light Green | `#1A8A1A` | Hover states, CTAs             |
| `--color-white`       | White     | `#FFFFFF` | Backgrounds, text on dark      |
| `--color-off-white`   | Off-White | `#F9F9F6` | Section backgrounds            |

### Typography
- **Display font**: Playfair Display (Google Fonts) — used for headings, hero title
- **Body font**: Source Sans 3 (Google Fonts) — clean, readable for body text
- Both loaded from Google Fonts for performance (with `display=swap`)

### Flag Stripe Accent
A 5-color horizontal stripe (Black → Red → White → Green → Black) is used throughout the design to subtly reference the Kenyan flag. It appears on:
- Site header top border
- Footer top border
- Page header bottom border
- Value cards top border accent

---

## Plugins & Rationale

| Plugin | Purpose | Why Chosen |
|--------|---------|-----------|
| **Wordfence Security** | WAF, malware scan, firewall | Industry standard for WP security, free tier covers essentials |
| **WP Mail SMTP** | Reliable email delivery | Fixes WordPress's unreliable default mail, supports all major SMTP providers |
| **Limit Login Attempts Reloaded** | Brute-force protection | Lightweight, blocks repeated failed logins |
| **Yoast SEO** | SEO optimization | Most trusted WP SEO plugin, handles meta, sitemaps, schema |
| **W3 Total Cache** | Performance caching | Page, browser, object caching — significant speed improvements |

**Total: 5 plugins** — one per core function, no bloat.

---

## Universal Acceptance Configuration

### What is Universal Acceptance?
UA ensures all valid email addresses and domain names work equally, including:
- **Internationalized email (EAI)**: `用户@例子.广告`, `مستخدم@مثال.إختبار`
- **New gTLDs**: `.africa`, `.nairobi`, `.ke`, `.shop`, `.tech`
- **Long domain labels**: up to 63 characters per label
- **Long TLDs**: up to 24+ characters

### How This Theme Implements UA

#### 1. Server-side email validator (`functions.php`)
```php
function kenya_validate_email(string $email): bool {
    // Does NOT restrict to ASCII-only
    // Allows unicode local parts and domains
    // Uses idn_to_ascii() for IDN domain validation
    // No regex that blocks valid formats
}
```

#### 2. WordPress core filter override
```php
// Override WP's strict is_email() filter
add_filter('is_email', function ($result, $email) {
    return kenya_validate_email($email) ? $email : false;
}, 10, 3);
```

#### 3. HTML form — no blocking patterns
```html
<input type="email"
  pattern="[^@\s]+@[^@\s]+"   <!-- loose pattern — just requires @ -->
  inputmode="email"
  unicode-bidi="plaintext"     <!-- supports RTL email addresses -->
>
```

#### 4. Client-side JavaScript validator
```javascript
function isValidEmail(email) {
    // Only checks: has @ with content on both sides, domain has a dot
    // Does NOT reject unicode, non-ASCII, or unusual formats
}
```

#### 5. UTF-8 throughout
- `AddDefaultCharset UTF-8` in .htaccess
- PHPMailer charset set to UTF-8 in SMTP config
- All HTML pages declare `charset=UTF-8`

---

## Registration & Email Flow

### Registration Process
1. User visits `/register`
2. Fills in: First Name, Last Name, Username, Email, Password, Terms
3. Form submits via AJAX to `wp-admin/admin-ajax.php`
4. Server validates with UA-compliant email validator
5. Creates WordPress user account
6. Sends **two emails**:
   - Confirmation email to the new user
   - Admin notification email
7. Returns success message to user

### Confirmation Email Features
- Styled HTML email with Kenyan branding (flag stripe header)
- Clear statement: **"We have received your registration."**
- Contains: Name, Email, Login link button
- Sent using `wp_mail()` with HTML content type
- UTF-8 encoded for international email addresses

### Admin Notification
- Brief plaintext email to the site admin
- Includes: Name, Email, link to Users admin panel

---

## Security Hardening

### What's Disabled
- ✅ **XML-RPC** — Disabled via `.htaccess` and `functions.php` filter
- ✅ **WordPress version disclosure** — Removed from `<head>` and feeds
- ✅ **File editing** — `DISALLOW_FILE_EDIT` constant set
- ✅ **User enumeration** — REST API `/wp/v2/users` endpoint blocked for non-admins
- ✅ **Directory listing** — `Options -Indexes` in `.htaccess`
- ✅ **PHP in uploads** — Rewrite rule blocks `.php` execution in uploads folder
- ✅ **Sensitive file access** — `.htaccess`, `wp-config.php`, `.log`, `.sql` files protected
- ✅ **Server info headers** — `Server` and `X-Powered-By` headers removed

### Security Headers Added
- `X-Frame-Options: SAMEORIGIN` — Anti-clickjacking
- `X-Content-Type-Options: nosniff` — Prevent MIME sniffing
- `X-XSS-Protection: 1; mode=block` — Legacy XSS filter
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: geolocation=(), microphone=(), camera=()`

### Login Security
- Custom neutral error message (doesn't reveal username vs password)
- Login attempt limiting via **Limit Login Attempts Reloaded** plugin
  - 3 attempts before lockout
  - 20-minute lockout duration
  - 4 lockouts before 24-hour ban
- Wordfence provides additional WAF and 2FA support

---

## Performance Optimizations

### Core PHP
- Emoji scripts removed (saves ~10KB per page load)
- Unnecessary `<head>` links removed (shortlink, feed links, RSD, WLW manifest)
- Main JS deferred (`defer` attribute)

### Apache (.htaccess)
- **Gzip compression** for HTML, CSS, JS, fonts, SVG
- **Browser caching** headers:
  - Images/fonts: 1 year (`immutable`)
  - CSS/JS: 1 month
  - HTML: no cache (always fresh)
- **Expires headers** via `mod_expires`

### Caching
- **W3 Total Cache** plugin handles:
  - Page caching (full HTML cache)
  - Browser caching coordination
  - Object caching (database query cache)
  - CDN integration (optional)

### Fonts
- Google Fonts loaded with `display=swap` — text visible immediately
- Only 2 font families loaded (Playfair Display + Source Sans 3)
- Fonts loaded via separate stylesheet (can be preloaded)

---

## SMTP Configuration

### Using the Drop-in Plugin (`kenya-smtp-config.php`)
1. Copy file to `/wp-content/plugins/`
2. Set environment variables OR edit the `define()` constants:
```php
define('KENYA_SMTP_HOST',       'smtp.gmail.com');
define('KENYA_SMTP_PORT',       '587');
define('KENYA_SMTP_ENCRYPTION', 'tls');
define('KENYA_SMTP_USERNAME',   'your@gmail.com');
define('KENYA_SMTP_PASSWORD',   'your-app-password');
```
3. Test by visiting: `yoursite.com/?kenya_smtp_test=1` (admin only)

### Using WP Mail SMTP Plugin (Recommended for GUI)
1. Go to **WP Admin → WP Mail SMTP → Settings**
2. Choose your mailer (Gmail, Mailgun, SendGrid, etc.)
3. Fill in credentials
4. Send test email

### Recommended SMTP Providers for Kenya
| Provider | Free Tier | Notes |
|----------|-----------|-------|
| **Brevo (Sendinblue)** | 300 emails/day | Excellent free tier, Kenya-friendly |
| **Mailgun** | 100 emails/day | Reliable, developer-friendly |
| **Gmail SMTP** | Free (Google account) | Requires App Password, 500/day limit |
| **SendGrid** | 100 emails/day | Enterprise-grade |

---

## Pages & Navigation

### Pages Created
| Page | Slug | Template | Content |
|------|------|----------|---------|
| Home | `/` | `template-home.php` | Hero, features, values, services, CTA |
| About | `/about` | `template-about.php` | Mission, values, story |
| Contact | `/contact` | `template-contact.php` | Form + contact info |
| Register | `/register` | `template-register.php` | Registration form |
| Login | `/wp-login.php` | Customized WP login | Custom styled |
| Privacy Policy | `/privacy-policy` | Default | Placeholder |
| Terms | `/terms` | Default | Placeholder |

### Navigation Menu
Primary menu contains: **Home → About → Contact → Register**
Register appears as a highlighted CTA button in the header.

---

## Post-Deploy Checklist

After deploying, complete these steps:

### Immediate (Required)
- [ ] **Activate theme**: WP Admin → Appearance → Themes → Kenya Professional Child → Activate
- [ ] **Run setup script**: `bash setup-kenya-site.sh` or `wp eval-file wp-setup.php`
- [ ] **Configure SMTP**: WP Admin → WP Mail SMTP → Settings (add your credentials)
- [ ] **Test email**: Visit `yoursite.com/?kenya_smtp_test=1` (as admin)
- [ ] **Test registration**: Register a new account, check confirmation email arrives
- [ ] **Replace .htaccess**: Merge or replace root `.htaccess` with the provided file

### Recommended
- [ ] **Upload site logo**: WP Admin → Appearance → Customize → Site Identity
- [ ] **Update site name & tagline**: WP Admin → Settings → General
- [ ] **Set admin email**: WP Admin → Settings → General → Administration Email
- [ ] **Configure Wordfence**: WP Admin → Wordfence → Dashboard → run initial scan
- [ ] **Configure W3 Total Cache**: WP Admin → Performance → General Settings
- [ ] **Set up Yoast SEO**: WP Admin → SEO → Configuration Wizard
- [ ] **Add privacy policy content**: WP Admin → Pages → Privacy Policy
- [ ] **Add terms content**: WP Admin → Pages → Terms & Conditions
- [ ] **Test on mobile**: Check responsive design on real device
- [ ] **Test international email**: Register with `test@münchen.de` or `user@例子.广告`

### Security (Post-Deploy)
- [ ] Change default admin username if still "admin"
- [ ] Enable 2FA via Wordfence
- [ ] Configure Wordfence firewall to "Extended Protection" mode
- [ ] Verify XML-RPC is blocked: `curl -d '...' yoursite.com/xmlrpc.php` should return 403
- [ ] Review Wordfence scan results
- [ ] Set up automated backups (UpdraftPlus or host-level)

---

## Support & Customization

### Changing Brand Colors
Edit the CSS custom properties in `style.css`:
```css
:root {
  --color-red:   #BB0000;  /* Change to your brand color */
  --color-green: #006600;  /* Change to your brand color */
}
```

### Changing Site Name / Logo
WP Admin → Appearance → Customize → Site Identity

### Adding New Pages
1. Create page in WP Admin
2. Set page template (if custom) via Page Attributes
3. Add to Primary Menu via WP Admin → Appearance → Menus

### Adding Social Links
Edit `footer.php` — replace `href="#"` with your actual social URLs.

---

*Documentation version 1.0 — Kenya Professional Child Theme*
