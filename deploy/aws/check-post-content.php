<?php
require '/var/www/html/wp-load.php';
$p = get_post(5673);
echo 'post_content len=' . strlen($p->post_content) . "\n";
echo 'post_content=' . substr($p->post_content, 0, 200) . "\n";
echo 'has brz-root=' . (strpos($p->post_content, 'brz-root') !== false ? 'yes' : 'no') . "\n";
echo 'brizy_enabled=' . get_post_meta(5673, 'brizy_enabled', true) . "\n";
