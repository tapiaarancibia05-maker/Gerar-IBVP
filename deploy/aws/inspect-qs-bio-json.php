<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 4068;
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
$editor_json = base64_decode($data['brizy-post']['editor_data'], true);

$uid = 'qDIppkGyZkFL';
$pos = strpos($editor_json, $uid);
echo substr($editor_json, $pos, 3500);
