#!/bin/bash
set -e
NEW="98.93.93.128"
NEW_URL="http://${NEW}"
sudo sed -i "s|define('WP_HOME', 'http://[^']*')|define('WP_HOME', '${NEW_URL}')|g" /var/www/html/wp-config.php
sudo sed -i "s|define('WP_SITEURL', 'http://[^']*')|define('WP_SITEURL', '${NEW_URL}')|g" /var/www/html/wp-config.php
sudo mysql gerar_wp -e "UPDATE ibv_options SET option_value='${NEW_URL}' WHERE option_name IN ('siteurl','home');"
sudo mysql gerar_wp -e "UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://3.236.144.229', '${NEW_URL}') WHERE option_value LIKE '%3.236.144.229%';"
sudo mysql gerar_wp -e "UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://3.236.144.229', '${NEW_URL}') WHERE post_content LIKE '%3.236.144.229%';"
sudo mysql gerar_wp -e "UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, 'http://3.236.144.229', '${NEW_URL}') WHERE meta_value LIKE '%3.236.144.229%';"
echo "siteurl/home:"
sudo mysql gerar_wp -N -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"
echo "old_ip_in_files:"
sudo grep -r '3.236.144.229' /var/www/html 2>/dev/null | wc -l
curl -sI "http://127.0.0.1/" -H "Host: ${NEW}" | head -5
