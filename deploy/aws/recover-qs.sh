#!/bin/bash
DB=$(sudo grep DB_NAME /var/www/html/wp-config.php | head -1 | sed "s/.*'\([^']*\)'.*/\1/" | tr -d '\r')
echo "DB=$DB"
sudo mysql -N "$DB" -e "SELECT meta_key FROM wp_postmeta WHERE post_id=4068 AND meta_key LIKE 'brizy%'"
sudo mysql -N "$DB" -e "DELETE FROM wp_postmeta WHERE post_id=4068 AND meta_key='brizy-need-compile'"
echo "deleted need-compile"
curl -sI http://127.0.0.1/quienes-somos/ | head -n 1
