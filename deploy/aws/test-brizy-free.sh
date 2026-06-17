#!/bin/bash
sudo mysql gerar_wp <<'SQL'
UPDATE ibv_options SET option_value = 'a:1:{i:0;s:15:"brizy/brizy.php";}' WHERE option_name = 'active_plugins';
SQL
cd /var/www/html
sudo -u www-data php /tmp/brizy-regen.php 2>&1
echo "=== page check ==="
curl -sL http://127.0.0.1/quienes-somos/ | grep -o 'brz-inline-css\|brz-static.*css\|</button>!function' | head -5
curl -sL -o /dev/null -w "size:%{size_download} http:%{http_code}\n" http://127.0.0.1/quienes-somos/
