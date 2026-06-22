<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
$editor_json = base64_decode($data['brizy-post']['editor_data'], true);

$pos = stripos($editor_json, 'Distintivos de nuestra');
echo substr($editor_json, $pos, 1800) . "\n";
