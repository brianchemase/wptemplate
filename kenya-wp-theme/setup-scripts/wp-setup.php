<?php
/**
 * Kenya WordPress Setup — PHP WP-CLI Script
 * Run with: wp eval-file wp-setup.php
 *
 * This automates all configuration that requires WordPress to be loaded.
 */

// ── Theme activation ────────────────────────────────────────
switch_theme('kenya-child');
echo "✓ Theme activated: kenya-child\n";

// ── General settings ────────────────────────────────────────
update_option('timezone_string', 'Africa/Nairobi');
update_option('date_format',     'j F Y');
update_option('time_format',     'H:i');
update_option('start_of_week',   1); // Monday
update_option('users_can_register', 1);
update_option('default_role',    'subscriber');
update_option('blogdescription', 'Proudly Kenyan · Globally Connected');
echo "✓ General settings configured\n";

// ── Permalink structure ─────────────────────────────────────
global $wp_rewrite;
$wp_rewrite->set_permalink_structure('/%postname%/');
$wp_rewrite->flush_rules(true);
echo "✓ Permalinks set to /%postname%/\n";

// ── Pages ───────────────────────────────────────────────────
$pages = [
    [
        'title'    => 'Home',
        'slug'     => 'home',
        'template' => 'template-home.php',
        'content'  => '',
    ],
    [
        'title'    => 'About',
        'slug'     => 'about',
        'template' => 'template-about.php',
        'content'  => '',
    ],
    [
        'title'    => 'Contact',
        'slug'     => 'contact',
        'template' => 'template-contact.php',
        'content'  => '[kenya_contact_form]',
    ],
    [
        'title'    => 'Register',
        'slug'     => 'register',
        'template' => 'template-register.php',
        'content'  => '[kenya_registration_form]',
    ],
    [
        'title'    => 'Privacy Policy',
        'slug'     => 'privacy-policy',
        'template' => '',
        'content'  => '<p>This privacy policy governs the collection and use of personal information on this website.</p>',
    ],
    [
        'title'    => 'Terms & Conditions',
        'slug'     => 'terms',
        'template' => '',
        'content'  => '<p>By using this website you agree to our terms and conditions.</p>',
    ],
];

$home_id = 0;
foreach ($pages as $page) {
    $existing = get_page_by_path($page['slug']);
    if ($existing) {
        $page_id = $existing->ID;
        echo "→ Page '{$page['title']}' already exists (ID: {$page_id})\n";
    } else {
        $page_id = wp_insert_post([
            'post_title'   => $page['title'],
            'post_name'    => $page['slug'],
            'post_content' => $page['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ]);
        echo "✓ Created page '{$page['title']}' (ID: {$page_id})\n";
    }

    if (!empty($page['template'])) {
        update_post_meta($page_id, '_wp_page_template', $page['template']);
    }

    if ($page['slug'] === 'home') {
        $home_id = $page_id;
    }
}

// Set front page
if ($home_id) {
    update_option('show_on_front', 'page');
    update_option('page_on_front', $home_id);
    echo "✓ Front page set to Home (ID: {$home_id})\n";
}

// ── Nav menu ────────────────────────────────────────────────
$menu_name = 'Primary Menu';
$menu_id   = wp_create_nav_menu($menu_name);

if (!is_wp_error($menu_id)) {
    $nav_pages = ['Home' => 'home', 'About' => 'about', 'Contact' => 'contact', 'Register' => 'register'];
    foreach ($nav_pages as $label => $slug) {
        $p = get_page_by_path($slug);
        if ($p) {
            wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'     => $label,
                'menu-item-object-id' => $p->ID,
                'menu-item-object'    => 'page',
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ]);
        }
    }
    $locations = get_theme_mod('nav_menu_locations', []);
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
    echo "✓ Navigation menu created and assigned\n";
}

// ── Delete sample content ───────────────────────────────────
$sample = get_page_by_path('sample-page');
if ($sample) {
    wp_delete_post($sample->ID, true);
    echo "✓ Deleted sample page\n";
}

$hello = get_posts(['name' => 'hello-world', 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1]);
if ($hello) {
    wp_delete_post($hello[0]->ID, true);
    echo "✓ Deleted hello world post\n";
}

// ── Security options ────────────────────────────────────────
// Store WP version in option (already stripped from public by functions.php)
update_option('show_avatars', 1);
update_option('comment_moderation', 1);
update_option('comment_previously_approved', 1);
echo "✓ Security options configured\n";

// ── Limit Login Attempts config ─────────────────────────────
update_option('limit_login_allowed_retries', 3);
update_option('limit_login_lockout_duration', 1200); // 20 minutes
update_option('limit_login_allowed_lockouts', 4);
update_option('limit_login_long_duration', 86400); // 24 hours
echo "✓ Login attempt limits configured\n";

echo "\n✅ PHP setup complete!\n";
echo "Now configure SMTP via: WP Admin → WP Mail SMTP → Settings\n";
