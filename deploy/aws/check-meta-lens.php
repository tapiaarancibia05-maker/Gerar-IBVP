<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 5673;
$rows = $wpdb->get_results($wpdb->prepare(
	"SELECT meta_key, LENGTH(meta_value) AS len FROM {$wpdb->postmeta} WHERE post_id = %d",
	$page_id
));
foreach ($rows as $r) {
	if (str_contains($r->meta_key, 'brizy')) {
		echo "{$r->meta_key} len={$r->len}\n";
	}
}
