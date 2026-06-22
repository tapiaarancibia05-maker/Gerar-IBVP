<?php
require '/var/www/html/wp-load.php';
global $wpdb;
foreach ([2105, 5711] as $id) {
    echo "\npost $id: " . get_post_field('post_name', $id) . "\n";
    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT meta_key, LENGTH(meta_value) len FROM {$wpdb->postmeta} WHERE post_id=%d AND meta_key LIKE %s ORDER BY meta_key",
        $id,
        '%brizy%'
    ));
    foreach ($rows as $r) {
        echo "  {$r->meta_key} len={$r->len}\n";
    }
}
