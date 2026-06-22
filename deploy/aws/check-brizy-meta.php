<?php
require '/var/www/html/wp-load.php';
global $wpdb;
$tables = $wpdb->get_col("SHOW TABLES LIKE '{$wpdb->prefix}brizy%'");
echo implode("\n", $tables) . "\n";

$meta = $wpdb->get_results("SELECT meta_key, LENGTH(meta_value) AS len FROM {$wpdb->postmeta} WHERE post_id=5065 ORDER BY meta_key");
foreach ($meta as $m) {
	if (strpos($m->meta_key, 'brizy') !== false || strpos($m->meta_key, 'su_') !== false) {
		echo "{$m->meta_key} len={$m->len}\n";
	}
}
