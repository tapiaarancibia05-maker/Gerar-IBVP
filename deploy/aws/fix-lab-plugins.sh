#!/bin/bash
# Deja solo plugins presentes en el lab para evitar pantalla en blanco.
sudo mysql gerar_wp <<'SQL'
UPDATE ibv_options SET option_value = 'a:3:{i:0;s:15:"brizy/brizy.php";i:1;s:23:"brizy-pro/brizy-pro.php";i:2;s:43:"shortcodes-ultimate/shortcodes-ultimate.php";}' WHERE option_name = 'active_plugins';
SQL
echo "active_plugins updated"
for p in / /quienes-somos/ /wp-login.php; do
  echo -n "$p "
  curl -sL -o /dev/null -w "%{http_code}:%{size_download}\n" "http://127.0.0.1$p"
done
