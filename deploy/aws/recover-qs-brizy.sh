#!/bin/bash
set -e
for f in \
  /var/www/html/wp-content/plugins/brizy-pro/main.php \
  /var/www/html/wp-content/plugins/brizy-pro/content/placeholders/post-loop.php
do
  if sudo test -f "$f"; then
    sudo sed -i 's/new Brizy_Content_PlaceholderProvider($context)/Brizy_Content_PlaceholderProvider::getInstance($context)/g' "$f"
    echo "patched $f"
  fi
done

sudo mysql gerar_wp -e "DELETE FROM ibv_postmeta WHERE post_id=4068 AND meta_key='brizy-need-compile'"
echo "cleared need-compile"

curl -sI http://127.0.0.1/quienes-somos/ | grep HTTP
python3 - <<'PY'
import urllib.request
h = urllib.request.urlopen('http://127.0.0.1/quienes-somos/', timeout=20).read().decode('utf-8', 'replace')
print('minnesota_count=', h.count('Vivimos en Chile durante un año'))
PY
