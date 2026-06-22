#!/bin/bash
set -e
# Activar Brizy en Home (ID 9) y recompilar en lab
cd /var/www/html
sudo -u www-data php -r "
define('WP_USE_THEMES', false);
require 'wp-load.php';
\$id = 9;
update_post_meta(\$id, 'brizy_enabled', 1);
update_post_meta(\$id, Brizy_Editor_Post::BRIZY_POST_NEEDS_COMPILE_KEY, 1);
echo 'brizy_enabled=1 for page ' . \$id . PHP_EOL;
try {
    \$post = Brizy_Editor_Post::get(\$id);
    \$post->compile_page();
    \$post->savePost();
    echo 'compiled ' . \$id . PHP_EOL;
} catch (Throwable \$e) {
    echo 'err: ' . \$e->getMessage() . PHP_EOL;
    exit(1);
}
echo 'enabled=' . get_post_meta(\$id, 'brizy_enabled', true) . PHP_EOL;
"

IP=$(curl -sf -H "X-aws-ec2-metadata-token: $(curl -sf -X PUT http://169.254.169.254/latest/api/token -H 'X-aws-ec2-metadata-token-ttl-seconds: 60')" http://169.254.169.254/latest/meta-data/public-ipv4)
echo "=== HTTP checks http://${IP} ==="
curl -sL -o /dev/null -w "home:%{http_code} size:%{size_download}\n" "http://${IP}/"
curl -sL "http://${IP}/" | grep -c 'brz-section' || true
curl -sL "http://${IP}/" | grep -c 'wp-block-cover' || true
curl -sL "http://${IP}/" | grep -c 'wp-block-navigation' || true
