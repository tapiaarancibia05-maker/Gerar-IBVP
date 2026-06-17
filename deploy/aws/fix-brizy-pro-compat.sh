#!/bin/bash
set -e
# Parche: Brizy 2.7 hizo privado el constructor; Pro 2.4.36 aun usa new directo.
for f in \
  /var/www/html/wp-content/plugins/brizy-pro/main.php \
  /var/www/html/wp-content/plugins/brizy-pro/content/placeholders/post-loop.php
do
  if [ -f "$f" ]; then
    sudo sed -i 's/new Brizy_Content_PlaceholderProvider(\$context)/Brizy_Content_PlaceholderProvider::getInstance($context)/g' "$f"
    echo "patched $f"
  fi
done

if [ -f /tmp/patch-brizy-registry.php ]; then
  sudo cp /tmp/patch-brizy-registry.php /var/www/html/_patch_registry.php
  sudo php /var/www/html/_patch_registry.php
  sudo rm -f /var/www/html/_patch_registry.php
fi

sudo mysql gerar_wp <<'SQL'
UPDATE ibv_options SET option_value = 'a:2:{i:0;s:23:"brizy-pro/brizy-pro.php";i:1;s:15:"brizy/brizy.php";}' WHERE option_name = 'active_plugins';
SQL

cd /var/www/html
if [ -f /tmp/brizy-regen.php ]; then
  sudo cp /tmp/brizy-regen.php _brizy_regen.php
  sudo chown www-data:www-data _brizy_regen.php
  sudo -u www-data php _brizy_regen.php
  sudo rm -f _brizy_regen.php
fi

echo "=== DC tags visible? ==="
curl -sL http://127.0.0.1/quienes-somos/ | grep -c 'brizy_dc_post_loop' || true
curl -sL http://127.0.0.1/quienes-somos/ | grep -c 'Últimos Sermones' || true
curl -sL -o /dev/null -w "http:%{http_code} size:%{size_download}\n" http://127.0.0.1/quienes-somos/
