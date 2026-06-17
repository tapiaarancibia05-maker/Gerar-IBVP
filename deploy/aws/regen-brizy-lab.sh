#!/bin/bash
set -e
# Regenerar paginas Brizy y silenciar debug en pantalla.
sudo sed -i "s/define('WP_DEBUG_DISPLAY', true)/define('WP_DEBUG_DISPLAY', false)/" /var/www/html/wp-config.php 2>/dev/null || true

# Plugins activos que existen en disco
sudo mysql gerar_wp <<'SQL'
UPDATE ibv_options SET option_value = 'a:2:{i:0;s:23:"brizy-pro/brizy-pro.php";i:1;s:15:"brizy/brizy.php";}' WHERE option_name = 'active_plugins';
SQL

# Limpiar cache compilado Brizy (fuerza recompilar al visitar)
sudo rm -rf /var/www/html/wp-content/cache/brizy 2>/dev/null || true
sudo find /var/www/html/wp-content/uploads/brizy -maxdepth 2 -type d -name 'css' -exec rm -rf {} + 2>/dev/null || true

# Recompilar via PHP (WP bootstrap)
sudo tee /var/www/html/_brizy_regen.php >/dev/null <<'PHP'
<?php
define('WP_USE_THEMES', false);
require '/var/www/html/wp-load.php';
if (!class_exists('Brizy_Editor')) { fwrite(STDERR, "Brizy missing\n"); exit(1); }
$ids = [4068, 5673, 2105];
foreach ($ids as $id) {
    try {
        update_post_meta($id, Brizy_Editor_Post::BRIZY_POST_NEEDS_COMPILE_KEY, 1);
        $post = Brizy_Editor_Post::get($id);
        $post->compile_page();
        $post->savePost();
        echo "compiled $id\n";
    } catch (Throwable $e) {
        echo "error $id: " . $e->getMessage() . "\n";
    }
}
PHP
sudo chown www-data:www-data /var/www/html/_brizy_regen.php
cd /var/www/html && sudo -u www-data php _brizy_regen.php || true
sudo rm -f /var/www/html/_brizy_regen.php

echo "=== test quienes-somos ==="
curl -sL http://127.0.0.1/quienes-somos/ | grep -c 'brz-inline-css\|class="brz-' | head -1
curl -sL http://127.0.0.1/quienes-somos/ | grep -c '</button>!function' || echo "0 broken-form"
