#!/bin/bash
# Instala el header IBVP en el lab (mu-plugin).
set -euo pipefail

LAB_IP="${1:-$(cat "$(dirname "$0")/LAB_IP" 2>/dev/null | tr -d '\r\n')}"
if [ -z "$LAB_IP" ]; then
  echo "Usage: $0 [lab-ip]  (or set deploy/aws/LAB_IP)"
  exit 1
fi
KEY="${2:-deploy/aws/created/gerar-ibvp-lab.pem}"
REMOTE="ubuntu@${LAB_IP}"
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"

echo "→ Subiendo ibvp-site-header a ${LAB_IP}..."
ssh -i "${ROOT}/${KEY}" "${REMOTE}" "rm -rf /tmp/ibvp-header-deploy && mkdir -p /tmp/ibvp-header-deploy"
scp -i "${ROOT}/${KEY}" -r \
	"${ROOT}/deploy/wordpress/mu-plugins/ibvp-site-header.php" \
	"${ROOT}/deploy/wordpress/mu-plugins/ibvp-site-header" \
	"${REMOTE}:/tmp/ibvp-header-deploy/"

ssh -i "${ROOT}/${KEY}" "${REMOTE}" 'bash -s' <<'REMOTE'
set -euo pipefail
sudo mkdir -p /var/www/html/wp-content/mu-plugins/ibvp-site-header
sudo cp /tmp/ibvp-header-deploy/ibvp-site-header.php /var/www/html/wp-content/mu-plugins/
sudo cp /tmp/ibvp-header-deploy/ibvp-site-header/* /var/www/html/wp-content/mu-plugins/ibvp-site-header/
sudo chown -R www-data:www-data /var/www/html/wp-content/mu-plugins/ibvp-site-header.php /var/www/html/wp-content/mu-plugins/ibvp-site-header
rm -rf /tmp/ibvp-header-deploy
echo "OK: mu-plugin instalado"
REMOTE

echo "→ Verificando home..."
curl -sL "http://${LAB_IP}/" | grep -o 'ibvp-header' | head -3 || echo "(revisar manualmente)"
