<?php
require '/var/www/html/wp-load.php';
global $wpdb;
$rows = $wpdb->get_results($wpdb->prepare(
	"SELECT meta_key, LENGTH(meta_value) AS len FROM {$wpdb->postmeta} WHERE post_id=%d AND meta_key LIKE %s ORDER BY meta_key",
	4068,
	'brizy%'
));
foreach ($rows as $r) {
	echo "{$r->meta_key} len={$r->len}\n";
}
