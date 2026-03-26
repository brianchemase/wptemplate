#!/bin/bash
# ============================================================
# Kenya WordPress Site — Full Setup Script
# Run this from your WordPress root directory:
#   bash setup-kenya-site.sh
# OR via WP-CLI:
#   wp eval-file setup-kenya-site.sh
# ============================================================

echo "============================================"
echo "  Kenya Professional WordPress Site Setup"
echo "============================================"

WP_PATH="/var/www/html"    # ← Change to your WP root if different
THEME_DIR="$WP_PATH/wp-content/themes/kenya-child"

# ── 1. INSTALL & ACTIVATE CHILD THEME ───────────────────────
echo "[1/8] Setting up Kenya child theme..."
mkdir -p "$THEME_DIR/js"
# (Files already copied by the deploy step)
cd "$WP_PATH"

# Activate theme
wp theme activate kenya-child 2>/dev/null && echo "  ✓ Theme activated" || echo "  ✗ Activate manually: wp theme activate kenya-child"

# ── 2. INSTALL & CONFIGURE PLUGINS ──────────────────────────
echo "[2/8] Installing plugins..."

PLUGINS=(
  "wordfence"                   # Security + WAF
  "wp-mail-smtp"                # SMTP email delivery
  "limit-login-attempts-reloaded"  # Brute-force protection
  "wordpress-seo"               # Yoast SEO
  "w3-total-cache"              # Performance / caching
)

for plugin in "${PLUGINS[@]}"; do
  wp plugin install "$plugin" --activate 2>/dev/null && echo "  ✓ $plugin installed & activated" || echo "  ✗ $plugin — install manually"
done

# ── 3. CREATE PAGES ─────────────────────────────────────────
echo "[3/8] Creating pages..."

declare -A PAGES=(
  ["home"]="Home"
  ["about"]="About"
  ["contact"]="Contact"
  ["register"]="Register"
)

declare -A TEMPLATES=(
  ["home"]="template-home.php"
  ["about"]="template-about.php"
  ["contact"]="template-contact.php"
  ["register"]="template-register.php"
)

declare -A CONTENT=(
  ["contact"]="[kenya_contact_form]"
  ["register"]="[kenya_registration_form]"
)

for slug in "${!PAGES[@]}"; do
  title="${PAGES[$slug]}"
  template="${TEMPLATES[$slug]}"
  content="${CONTENT[$slug]:-}"

  existing=$(wp post list --post_type=page --post_status=publish --name="$slug" --field=ID 2>/dev/null)
  if [ -n "$existing" ]; then
    echo "  → Page '$title' already exists (ID: $existing)"
    wp post meta update "$existing" _wp_page_template "$template" 2>/dev/null
    continue
  fi

  if [ -n "$content" ]; then
    PAGE_ID=$(wp post create --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --post_content="$content" --porcelain 2>/dev/null)
  else
    PAGE_ID=$(wp post create --post_type=page --post_status=publish --post_title="$title" --post_name="$slug" --porcelain 2>/dev/null)
  fi

  if [ -n "$PAGE_ID" ]; then
    wp post meta update "$PAGE_ID" _wp_page_template "$template" 2>/dev/null
    echo "  ✓ Page '$title' created (ID: $PAGE_ID)"
  fi
done

# ── 4. SET FRONT PAGE ───────────────────────────────────────
echo "[4/8] Setting front page..."
HOME_ID=$(wp post list --post_type=page --name=home --field=ID 2>/dev/null)
if [ -n "$HOME_ID" ]; then
  wp option update show_on_front page 2>/dev/null
  wp option update page_on_front "$HOME_ID" 2>/dev/null
  echo "  ✓ Front page set to Home (ID: $HOME_ID)"
fi

# ── 5. CREATE NAV MENU ──────────────────────────────────────
echo "[5/8] Creating navigation menu..."
MENU_NAME="Primary Menu"
MENU_EXISTS=$(wp menu list --field=name 2>/dev/null | grep -c "$MENU_NAME")

if [ "$MENU_EXISTS" -eq "0" ]; then
  MENU_ID=$(wp menu create "$MENU_NAME" --porcelain 2>/dev/null)
  echo "  ✓ Menu created (ID: $MENU_ID)"

  for slug in home about contact register; do
    PAGE_ID=$(wp post list --post_type=page --name="$slug" --field=ID 2>/dev/null)
    if [ -n "$PAGE_ID" ]; then
      wp menu item add-post "$MENU_ID" "$PAGE_ID" 2>/dev/null && echo "  ✓ Added '$slug' to menu"
    fi
  done

  wp menu location assign "$MENU_ID" primary 2>/dev/null && echo "  ✓ Menu assigned to primary location"
else
  echo "  → Primary menu already exists"
fi

# ── 6. WORDPRESS HARDENING ──────────────────────────────────
echo "[6/8] Hardening WordPress security..."

# Disable file editing
wp config set DISALLOW_FILE_EDIT true --raw 2>/dev/null && echo "  ✓ File editing disabled"

# Disable file mods (optional — comment out if you need plugin install via WP admin)
# wp config set DISALLOW_FILE_MODS true --raw 2>/dev/null

# Set debug off in production
wp config set WP_DEBUG false --raw 2>/dev/null
wp config set WP_DEBUG_LOG false --raw 2>/dev/null
wp config set WP_DEBUG_DISPLAY false --raw 2>/dev/null

# User registration — allow (needed for Register page)
wp option update users_can_register 1 2>/dev/null && echo "  ✓ User registration enabled"

# Default user role
wp option update default_role subscriber 2>/dev/null && echo "  ✓ Default role set to subscriber"

# Update WordPress salt keys for extra security
# wp config shuffle-salts 2>/dev/null && echo "  ✓ Security salts shuffled"

# ── 7. PERFORMANCE OPTIONS ──────────────────────────────────
echo "[7/8] Configuring performance..."

# Set permalink structure
wp rewrite structure '/%postname%/' 2>/dev/null && echo "  ✓ Permalink structure set to /%postname%/"
wp rewrite flush 2>/dev/null

# Set timezone to Nairobi
wp option update timezone_string 'Africa/Nairobi' 2>/dev/null && echo "  ✓ Timezone set to Africa/Nairobi"

# ── 8. FINAL CLEANUP ────────────────────────────────────────
echo "[8/8] Final cleanup..."

# Remove default 'Sample Page' and 'Hello World' post
SAMPLE_ID=$(wp post list --post_type=page --name=sample-page --field=ID 2>/dev/null)
[ -n "$SAMPLE_ID" ] && wp post delete "$SAMPLE_ID" --force 2>/dev/null && echo "  ✓ Removed sample page"

HELLO_ID=$(wp post list --post_type=post --name=hello-world --field=ID 2>/dev/null)
[ -n "$HELLO_ID" ] && wp post delete "$HELLO_ID" --force 2>/dev/null && echo "  ✓ Removed hello world post"

# Flush cache
wp cache flush 2>/dev/null && echo "  ✓ Cache flushed"
wp rewrite flush 2>/dev/null && echo "  ✓ Rewrite rules flushed"

echo ""
echo "============================================"
echo "  ✅ Setup Complete!"
echo "============================================"
echo ""
echo "NEXT STEPS:"
echo "  1. Configure SMTP: WP Admin → WP Mail SMTP → Settings"
echo "     - Add your SMTP host, port, username, password"
echo "  2. Configure Wordfence: WP Admin → Wordfence → Dashboard"
echo "  3. Configure W3 Total Cache for best performance"
echo "  4. Add your content to each page"
echo "  5. Upload your logo at: WP Admin → Appearance → Customize → Site Identity"
echo ""
