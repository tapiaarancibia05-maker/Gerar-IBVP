<?php
require '/var/www/html/wp-load.php';

global $wpdb;
$post_id = 5065;
$slug = get_post_field('post_name', $post_id);
echo "post $post_id slug=$slug\n";

foreach (['brizy', 'brizy_enabled', 'brizy_post_uid'] as $key) {
	$val = get_post_meta($post_id, $key, true);
	if (is_string($val)) {
		echo "$key len=" . strlen($val) . " has_su=" . (strpos($val, 'su_button') !== false ? 'yes' : 'no') . "\n";
	} else {
		echo "$key empty\n";
	}
}

$uid = get_post_meta($post_id, 'brizy_post_uid', true);
if ($uid) {
	$cache_dir = "/var/www/html/wp-content/uploads/brizy/$post_id";
	echo "cache dir exists: " . (is_dir($cache_dir) ? 'yes' : 'no') . "\n";
}

$active = get_option('active_plugins');
echo "active plugins:\n";
foreach ((array) $active as $p) {
	echo "  $p\n";
}
