<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
$editor_b64 = $data['brizy-post']['editor_data'] ?? '';
$editor_json = base64_decode($editor_b64, true);
if ($editor_json === false) {
	echo "base64 decode failed\n";
	exit(1);
}

echo 'decoded len=' . strlen($editor_json) . "\n";
$needles = ['lorem', 'Distintivos de nuestra', 'adipisicing'];
foreach ($needles as $n) {
	echo "$n: " . substr_count(strtolower($editor_json), strtolower($n)) . "\n";
}

$pos = stripos($editor_json, 'Distintivos de nuestra');
if ($pos !== false) {
	echo substr($editor_json, $pos, 600) . "\n";
}
