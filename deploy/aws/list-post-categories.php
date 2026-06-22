<?php
require '/var/www/html/wp-load.php';

$posts = get_posts(['post_type' => 'post', 'posts_per_page' => 50, 'post_status' => 'publish', 'orderby' => 'date', 'order' => 'DESC']);
echo "posts: " . count($posts) . "\n";
foreach ($posts as $p) {
    $cats = wp_get_post_categories($p->ID, ['fields' => 'all']);
    $names = array_map(fn($c) => $c->slug, $cats);
    echo "{$p->ID} {$p->post_name} | " . implode(',', $names) . " | " . mb_substr($p->post_title, 0, 50) . "\n";
}
