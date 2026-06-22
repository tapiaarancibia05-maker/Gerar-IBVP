<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);
$row = $wpdb->get_row($wpdb->prepare(
	"SELECT meta_key, LENGTH(meta_value) AS len, LEFT(meta_value, 80) AS start
	 FROM {$wpdb->postmeta}
	 WHERE post_id = %d AND meta_key LIKE 'brizy%'
	 ORDER BY meta_key",
	$page_id
), ARRAY_A);

foreach ($wpdb->get_results($wpdb->prepare(
	"SELECT meta_key, LENGTH(meta_value) AS len FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE 'brizy%'",
	$page_id
)) as $r) {
	echo "{$r->meta_key} len={$r->len}\n";
}

$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy' LIMIT 1",
	$page_id
));

echo "raw type: " . gettype($raw) . " len=" . (is_string($raw) ? strlen($raw) : 0) . "\n";
if (is_string($raw) && $raw !== '') {
	echo "start: " . substr($raw, 0, 100) . "\n";
	echo "lorem count: " . substr_count(strtolower($raw), 'lorem ipsum') . "\n";
}
