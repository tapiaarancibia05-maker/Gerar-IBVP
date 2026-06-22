#!/bin/bash
set -e
NEW="${1:-$(curl -sf -H "X-aws-ec2-metadata-token: $(curl -sf -X PUT http://169.254.169.254/latest/api/token -H 'X-aws-ec2-metadata-token-ttl-seconds: 60')" http://169.254.169.254/latest/meta-data/public-ipv4 2>/dev/null || true)}"
if [ -z "$NEW" ]; then
  echo "Usage: $0 <public-ip>"
  exit 1
fi
NEW_URL="http://${NEW}"
echo "Nueva IP lab: ${NEW_URL}"

# Reemplazar cualquier IP antigua conocida en wp-config
for OLD in 98.81.14.242 3.226.255.54 3.238.205.51 98.92.52.126 3.236.144.229 98.93.93.128; do
  if [ "$OLD" != "$NEW" ] && grep -q "http://${OLD}" /var/www/html/wp-config.php 2>/dev/null; then
    echo "  wp-config: ${OLD} -> ${NEW}"
    sudo sed -i "s|http://${OLD}|${NEW_URL}|g" /var/www/html/wp-config.php
  fi
done
# Si wp-config aun tiene otra IP distinta, reemplazar WP_HOME y WP_SITEURL directamente
sudo sed -i "s|define('WP_HOME', 'http://[^']*')|define('WP_HOME', '${NEW_URL}')|g" /var/www/html/wp-config.php
sudo sed -i "s|define('WP_SITEURL', 'http://[^']*')|define('WP_SITEURL', '${NEW_URL}')|g" /var/www/html/wp-config.php

sudo mysql gerar_wp <<SQL
UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://98.81.14.242', '${NEW_URL}') WHERE option_value LIKE '%98.81.14.242%';
UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://3.226.255.54', '${NEW_URL}') WHERE option_value LIKE '%3.226.255.54%';
UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://3.238.205.51', '${NEW_URL}') WHERE option_value LIKE '%3.238.205.51%';
UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://98.92.52.126', '${NEW_URL}') WHERE option_value LIKE '%98.92.52.126%';
UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://3.236.144.229', '${NEW_URL}') WHERE option_value LIKE '%3.236.144.229%';
UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://3.238.205.51', '${NEW_URL}') WHERE post_content LIKE '%3.238.205.51%';
UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://98.92.52.126', '${NEW_URL}') WHERE post_content LIKE '%98.92.52.126%';
UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://3.236.144.229', '${NEW_URL}') WHERE post_content LIKE '%3.236.144.229%';
UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, 'http://3.238.205.51', '${NEW_URL}') WHERE meta_value LIKE '%3.238.205.51%';
UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, 'http://98.92.52.126', '${NEW_URL}') WHERE meta_value LIKE '%98.92.52.126%';
UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, 'http://3.236.144.229', '${NEW_URL}') WHERE meta_value LIKE '%3.236.144.229%';
UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://98.93.93.128', '${NEW_URL}') WHERE option_value LIKE '%98.93.93.128%';
UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://98.93.93.128', '${NEW_URL}') WHERE post_content LIKE '%98.93.93.128%';
UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, 'http://98.93.93.128', '${NEW_URL}') WHERE meta_value LIKE '%98.93.93.128%';
UPDATE ibv_options SET option_value='${NEW_URL}' WHERE option_name IN ('siteurl','home');
SQL

echo "=== siteurl/home ==="
sudo mysql gerar_wp -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"
echo "=== HTTP ==="
curl -sL -o /dev/null -w "home:%{http_code} size:%{size_download}\n" "${NEW_URL}/"
curl -sL -o /dev/null -w "quienes:%{http_code} size:%{size_download}\n" "${NEW_URL}/quienes-somos/"
systemctl is-active apache2 mariadb
