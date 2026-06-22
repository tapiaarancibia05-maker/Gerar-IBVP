#!/bin/bash
echo "=== LAB MU-PLUGINS ==="
ls -la /var/www/html/wp-content/mu-plugins/
echo ""
echo "=== HEADER ASSETS ==="
ls -la /var/www/html/wp-content/mu-plugins/ibvp-site-header/ 2>/dev/null || echo "(none)"
echo ""
echo "=== VERSION HEADERS ==="
for f in /var/www/html/wp-content/mu-plugins/ibvp-*.php; do
  [ -f "$f" ] || continue
  echo "$(basename "$f"): $(grep -m1 'Version:' "$f" 2>/dev/null || echo '?')"
done
echo ""
echo "=== LAB-ONLY FILES ==="
ls /var/www/html/wp-content/mu-plugins/ibvp-lab* 2>/dev/null || echo "(none)"
ls /var/www/html/lab-ip.txt 2>/dev/null || true
echo ""
echo "=== BRIzy PLUGINS ==="
ls /var/www/html/wp-content/plugins/ | grep -i brizy || true
echo ""
echo "=== THEME ==="
ls /var/www/html/wp-content/themes/
echo ""
echo "=== CHECKSUMS mu-plugins ==="
md5sum /var/www/html/wp-content/mu-plugins/ibvp-*.php /var/www/html/wp-content/mu-plugins/ibvp-site-header/* 2>/dev/null
