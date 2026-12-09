#!/bin/sh
set -eu

if ! wp core is-installed; then
    : "${WP_ADMIN_PASSWORD:?Set WP_ADMIN_PASSWORD in .env before installing.}"
    wp core install --url="$WP_LAB_URL" --title='Golf 8 | Справочник' \
        --admin_user=labadmin --admin_email="$WP_ADMIN_EMAIL" \
        --admin_password="$WP_ADMIN_PASSWORD" --skip-email
fi

wp language core install ru_RU --activate
wp plugin install contact-form-7 shortcodes-ultimate --activate
cp -R /lab/start-v-webe wp-content/themes/
wp theme activate start-v-webe
wp rewrite structure '/%postname%/' --hard
wp eval-file /lab/seed.php
