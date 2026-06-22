#!/bin/bash
set -e
echo "=== HOST ==="
hostname
date
uptime
echo ""
echo "=== SERVICES ==="
for s in apache2 mariadb php8.3-fpm; do
  printf "%-20s " "$s"
  systemctl is-active "$s" 2>/dev/null || echo "n/a"
done
echo ""
echo "=== PORTS ==="
ss -tlnp | grep -E ':80|:443|:3306' || true
echo ""
echo "=== DISK / MEM ==="
df -h / /var/www/html 2>/dev/null | tail -n +2
free -h | head -2
echo ""
echo "=== WP URLS ==="
sudo mysql gerar_wp -N -e "SELECT option_name, option_value FROM ibv_options WHERE option_name IN ('siteurl','home');"
echo ""
echo "=== HTTP LOCAL ==="
for p in / /distintivos/ /quienes-somos/; do
  code=$(curl -sL -o /dev/null -w '%{http_code}' "http://127.0.0.1${p}")
  size=$(curl -sL -o /dev/null -w '%{size_download}' "http://127.0.0.1${p}")
  echo "${p} -> ${code} (${size} bytes)"
done
echo ""
echo "=== APACHE ERRORS (last 15) ==="
sudo tail -15 /var/log/apache2/error.log 2>/dev/null || true
echo ""
echo "=== PUBLIC IP ==="
curl -s --max-time 3 http://169.254.169.254/latest/meta-data/public-ipv4 || echo "no metadata"
