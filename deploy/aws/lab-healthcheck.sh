#!/bin/bash
set -e
OLD=98.81.14.242
NEW=$(curl -s http://169.254.169.254/latest/meta-data/public-ipv4)
echo "NEW_IP=${NEW}"
echo "=== DB siteurl/home ==="
sudo mysql gerar_wp -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"
echo "=== grep old IP in wp ==="
grep -r "${OLD}" /var/www/html/wp-config.php /var/www/html/.htaccess 2>/dev/null || true
grep -rl "${OLD}" /var/www/html/wp-content/uploads/brizy 2>/dev/null | head -3 || true
echo "=== updating all ibv_options with old IP ==="
sudo mysql gerar_wp -e "UPDATE ibv_options SET option_value = REPLACE(option_value, '${OLD}', '${NEW}') WHERE option_value LIKE '%${OLD}%';"
sudo mysql gerar_wp -e "UPDATE ibv_posts SET post_content = REPLACE(post_content, '${OLD}', '${NEW}') WHERE post_content LIKE '%${OLD}%';"
sudo mysql gerar_wp -e "UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, '${OLD}', '${NEW}') WHERE meta_value LIKE '%${OLD}%';"
echo "=== after update ==="
sudo mysql gerar_wp -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"
if grep -q "${OLD}" /var/www/html/.htaccess 2>/dev/null; then
  sudo sed -i "s/${OLD}/${NEW}/g" /var/www/html/.htaccess
fi
echo "=== HTTP ==="
curl -sI "http://${NEW}/" | head -3
curl -sL -o /dev/null -w "home:%{http_code} size:%{size_download}\n" "http://${NEW}/"
curl -sL -o /dev/null -w "quienes:%{http_code} size:%{size_download}\n" "http://${NEW}/quienes-somos/"
curl -sL -o /dev/null -w "distintivos:%{http_code} size:%{size_download}\n" "http://${NEW}/distintivos/"
TAGS=$(curl -sL "http://${NEW}/quienes-somos/" | grep -c 'brizy_dc_post_loop' || true)
echo "raw_dc_tags:${TAGS}"
systemctl is-active apache2 mariadb
