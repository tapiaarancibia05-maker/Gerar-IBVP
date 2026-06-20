#!/bin/bash
# Despliegue producción IBVP v1.4 — ejecutar en Terminal cPanel
# Uso: cd /home4/iglesi22/public_html && bash run-production-deploy.sh
set -euo pipefail

WP_ROOT="${WP_ROOT:-/home4/iglesi22/public_html}"
cd "$WP_ROOT"

echo "=== IBVP production deploy v1.4 ==="
echo "WP_ROOT=$WP_ROOT"
echo ""

run_once() {
  local script="$1"
  if [[ ! -f "$script" ]]; then
    echo "FALTA: $script (sube el paquete release-v1.4 primero)"
    exit 1
  fi
}

run_once patch-brizy-ibvp.php
php patch-brizy-ibvp.php
rm -f patch-brizy-ibvp.php

run_once configure-ibvp-contact-forms.php
php configure-ibvp-contact-forms.php
rm -f configure-ibvp-contact-forms.php

run_once activate-shortcodes.php
php activate-shortcodes.php
rm -f activate-shortcodes.php

run_once fix-pdf-symlinks.sh
sed -i 's/\r$//' fix-pdf-symlinks.sh
bash fix-pdf-symlinks.sh
rm -f fix-pdf-symlinks.sh

run_once post-deploy-verify.php
php post-deploy-verify.php
rm -f post-deploy-verify.php

echo ""
echo "=== Deploy script finished ==="
echo "Revisa manualmente: https://iglesiabiblicadevalparaiso.org/distintivos/"
