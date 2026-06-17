#!/bin/bash
set -e
echo "=== curl body size ==="
curl -sL http://127.0.0.1/ | wc -c
echo "=== siteurl/home ==="
sudo mysql gerar_wp -N -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home','template','stylesheet');"
echo "=== fatal in debug.log ==="
grep -i fatal /var/www/html/wp-content/debug.log | tail -5 || true
echo "=== last debug lines ==="
tail -3 /var/www/html/wp-content/debug.log
echo "=== page body sizes ==="
for p in / /quienes-somos/ /distintivos/ /wp-admin/; do
  n=$(curl -sL -o /dev/null -w "%{http_code}:%{size_download}" "http://127.0.0.1$p")
  echo "$p $n"
done
echo "=== brizy-pro present? ==="
ls -d /var/www/html/wp-content/plugins/brizy* 2>/dev/null || echo missing
echo "=== active plugins option ==="
sudo mysql gerar_wp -N -e "SELECT option_value FROM ibv_options WHERE option_name='active_plugins';" | head -c 500
echo
echo "=== front page ==="
sudo mysql gerar_wp -N -e "SELECT option_value FROM ibv_options WHERE option_name IN ('show_on_front','page_on_front');"

echo "=== test wp-login ==="
curl -sL http://127.0.0.1/wp-login.php | wc -c
echo "=== phpinfo test ==="
echo '<?php phpinfo();' | sudo tee /var/www/html/_lab_test.php >/dev/null
curl -s http://127.0.0.1/_lab_test.php | head -3 | wc -c
sudo rm -f /var/www/html/_lab_test.php
