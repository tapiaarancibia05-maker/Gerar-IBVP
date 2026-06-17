#!/bin/bash
# Bootstrap LAMP para laboratorio WordPress IBVP (Gerar) en Ubuntu 24.04.
set -euo pipefail

DB_NAME="${GERAR_DB_NAME:-gerar_wp}"
DB_USER="${GERAR_DB_USER:-gerar_wp}"
DB_PASS="${GERAR_DB_PASS:-GerarWp_Lab_2026!}"
SITE_URL="${GERAR_SITE_URL:-}"

export DEBIAN_FRONTEND=noninteractive

apt-get update -qq
apt-get install -y -qq apache2 mariadb-server \
  php php-mysql php-xml php-mbstring php-curl php-zip php-gd php-intl \
  libapache2-mod-php unzip curl

a2enmod rewrite
systemctl enable --now apache2 mariadb

mysql -e "CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
mysql -e "GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'localhost';"
mysql -e "FLUSH PRIVILEGES;"

chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html

cat >/root/gerar-lab.env <<EOF
GERAR_DB_NAME=${DB_NAME}
GERAR_DB_USER=${DB_USER}
GERAR_DB_PASS=${DB_PASS}
GERAR_SITE_URL=${SITE_URL}
EOF
chmod 600 /root/gerar-lab.env

echo "OK bootstrap LAMP — DB=${DB_NAME} user=${DB_USER}"
