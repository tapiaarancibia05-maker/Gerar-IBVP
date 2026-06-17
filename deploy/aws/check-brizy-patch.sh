#!/bin/bash
grep -n 'PlaceholderProvider' /var/www/html/wp-content/plugins/brizy-pro/main.php | head -3
grep -n 'PlaceholderProvider' /var/www/html/wp-content/plugins/brizy-pro/content/placeholders/post-loop.php | head -3
tail -5 /var/www/html/wp-content/debug.log 2>/dev/null
curl -sI http://127.0.0.1/quienes-somos/ | head -3
