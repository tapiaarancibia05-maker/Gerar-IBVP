<?php
require '/var/www/html/wp-load.php';
global $wpdb;
$rows = $wpdb->get_results("SELECT meta_key, LENGTH(meta_value) as len FROM {$wpdb->postmeta} WHERE post_id=5673 AND meta_key LIKE '%brizy%' ORDER BY meta_key");
foreach ($rows as $r) {
	echo $r->meta_key . ' len=' . $r->len . "\n";
}
