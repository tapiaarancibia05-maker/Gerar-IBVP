#!/bin/bash
set -euo pipefail

# Activa Shortcodes Ultimate y verifica botones PDF en artículos Brizy.
WP_ROOT="/var/www/html"

sudo -u www-data php -r "
require '$WP_ROOT/wp-load.php';
activate_plugin('shortcodes-ultimate/shortcodes-ultimate.php');
echo 'active: ' . (is_plugin_active('shortcodes-ultimate/shortcodes-ultimate.php') ? 'yes' : 'no') . PHP_EOL;
echo 'su_button: ' . (shortcode_exists('su_button') ? 'yes' : 'no') . PHP_EOL;
"

for path in /como-evangelizar-a-los-hijos/ /divorcio-y-nuevo-matrimonio/; do
  html=$(curl -sL "http://127.0.0.1${path}")
  if echo "$html" | grep -q 'su_button'; then
    echo "$path: RAW shortcode still visible"
  elif echo "$html" | grep -qi 'su-button\|sue-panel'; then
    echo "$path: button rendered OK"
  else
    echo "$path: no shortcode/button found"
  fi
done
