#!/bin/bash
# Diagnostico completo: redirecciones e IP antigua en el lab.
set -e
NEW="${1:-98.93.93.128}"
OLD="3.236.144.229"
NEW_URL="http://${NEW}"

echo "=== EC2 public IP (metadata) ==="
TOKEN=$(curl -sf -X PUT http://169.254.169.254/latest/api/token -H 'X-aws-ec2-metadata-token-ttl-seconds: 60' || true)
META=$(curl -sf -H "X-aws-ec2-metadata-token: $TOKEN" http://169.254.169.254/latest/meta-data/public-ipv4 2>/dev/null || echo "unknown")
echo "metadata_ip=$META expected=$NEW"

echo "=== wp-config ==="
grep -E "WP_HOME|WP_SITEURL" /var/www/html/wp-config.php || true

echo "=== siteurl/home ==="
sudo mysql gerar_wp -N -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"

echo "=== options con IP antigua ==="
sudo mysql gerar_wp -N -e "SELECT option_name FROM ibv_options WHERE option_value LIKE '%${OLD}%' LIMIT 30;"

echo "=== posts con IP antigua (content) ==="
sudo mysql gerar_wp -N -e "SELECT ID, post_type, post_title FROM ibv_posts WHERE post_content LIKE '%${OLD}%' OR guid LIKE '%${OLD}%' LIMIT 20;"

echo "=== postmeta con IP antigua ==="
sudo mysql gerar_wp -N -e "SELECT post_id, meta_key FROM ibv_postmeta WHERE meta_value LIKE '%${OLD}%' LIMIT 20;"

echo "=== archivos con IP antigua ==="
sudo grep -rl "$OLD" /var/www/html 2>/dev/null | head -20 || echo "(ninguno)"
COUNT=$(sudo grep -rl "$OLD" /var/www/html 2>/dev/null | wc -l || echo 0)
echo "file_count=$COUNT"

echo "=== HTTP headers / (Host $NEW) ==="
curl -sI "http://127.0.0.1/" -H "Host: ${NEW}" | head -12

echo "=== HTTP GET / redirect chain ==="
curl -sI -L "http://127.0.0.1/" -H "Host: ${NEW}" 2>&1 | grep -E '^HTTP|^Location' | head -10

echo "=== plugins activos (redirect) ==="
sudo php -r "
require '/var/www/html/wp-load.php';
foreach (get_option('active_plugins', []) as \$p) {
  if (stripos(\$p, 'redirect') !== false) echo \$p, PHP_EOL;
}
"

echo "=== FIX: actualizar URLs ==="
sudo sed -i "s|define('WP_HOME', 'http://[^']*')|define('WP_HOME', '${NEW_URL}')|g" /var/www/html/wp-config.php
sudo sed -i "s|define('WP_SITEURL', 'http://[^']*')|define('WP_SITEURL', '${NEW_URL}')|g" /var/www/html/wp-config.php
sudo mysql gerar_wp <<SQL
UPDATE ibv_options SET option_value='${NEW_URL}' WHERE option_name IN ('siteurl','home');
UPDATE ibv_options SET option_value = REPLACE(option_value, 'http://${OLD}', '${NEW_URL}') WHERE option_value LIKE '%${OLD}%';
UPDATE ibv_posts SET post_content = REPLACE(post_content, 'http://${OLD}', '${NEW_URL}') WHERE post_content LIKE '%${OLD}%';
UPDATE ibv_posts SET guid = REPLACE(guid, 'http://${OLD}', '${NEW_URL}') WHERE guid LIKE '%${OLD}%';
UPDATE ibv_postmeta SET meta_value = REPLACE(meta_value, 'http://${OLD}', '${NEW_URL}') WHERE meta_value LIKE '%${OLD}%';
SQL

echo "=== post-fix ==="
sudo mysql gerar_wp -N -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"
echo "files_with_old_ip=$(sudo grep -rl '$OLD' /var/www/html 2>/dev/null | wc -l)"

# Pagina estatica de prueba (sin WordPress)
sudo tee /var/www/html/lab-ip.txt >/dev/null <<EOF
LAB OK
IP=${NEW}
URL=${NEW_URL}
time=$(date -u +%Y-%m-%dT%H:%M:%SZ)
EOF
sudo chmod 644 /var/www/html/lab-ip.txt
echo "static_test=http://${NEW}/lab-ip.txt"
