#!/bin/bash
set -e
NEW="${1:-$(curl -sf http://169.254.169.254/latest/meta-data/public-ipv4)}"
NEW_URL="http://${NEW}"
echo "IP=${NEW}"

for OLD in 98.81.14.242 3.226.255.54 3.238.205.51 98.92.52.126 3.236.144.229 98.93.93.128; do
  sudo mysql gerar_wp -e "UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://${OLD}', '${NEW_URL}') WHERE option_value LIKE '%${OLD}%';" 2>/dev/null || true
  sudo mysql gerar_wp -e "UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://${OLD}', '${NEW_URL}') WHERE post_content LIKE '%${OLD}%';" 2>/dev/null || true
  sudo mysql gerar_wp -e "UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, 'http://${OLD}', '${NEW_URL}') WHERE meta_value LIKE '%${OLD}%';" 2>/dev/null || true
done

sudo mysql gerar_wp -e "UPDATE ibv_options SET option_value='${NEW_URL}' WHERE option_name IN ('siteurl','home');"
sudo sed -i "s|define('WP_HOME', 'http://[^']*')|define('WP_HOME', '${NEW_URL}')|g" /var/www/html/wp-config.php
sudo sed -i "s|define('WP_SITEURL', 'http://[^']*')|define('WP_SITEURL', '${NEW_URL}')|g" /var/www/html/wp-config.php

echo "=== siteurl/home ==="
sudo mysql gerar_wp -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"
echo "=== services ==="
systemctl is-active apache2 mariadb
echo "=== HTTP ==="
for p in / /distintivos/ /quienes-somos/; do
  curl -sL -o /dev/null -w "${p} %{http_code} %{size_download}\n" "http://127.0.0.1${p}"
done
