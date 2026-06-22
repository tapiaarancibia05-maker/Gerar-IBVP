<?php
require '/var/www/html/wp-load.php';

$pages = get_pages(['post_status' => 'publish', 'number' => 0]);
echo "PAGINAS publicadas: " . count($pages) . "\n";
foreach ($pages as $p) {
    echo "  /{$p->post_name}/ — {$p->post_title}\n";
}

$posts = get_posts(['post_status' => 'publish', 'numberposts' => 30, 'category_name' => 'distintivo']);
echo "\nARTICULOS distintivo: " . count($posts) . "\n";
foreach ($posts as $p) {
    echo "  /{$p->post_name}/ — {$p->post_title}\n";
}

echo "\nblogname=" . get_bloginfo('name') . "\n";
echo "description=" . get_bloginfo('description') . "\n";
echo "admin_email=" . get_option('admin_email') . "\n";

// Yoast home meta if present
$yoast = get_post_meta((int) get_option('page_on_front'), '_yoast_wpseo_metadesc', true);
if ($yoast) echo "yoast_home_desc=" . $yoast . "\n";
