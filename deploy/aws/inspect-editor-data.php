<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
$editor = $data['brizy-post']['editor_data'] ?? '';
echo 'editor_data len=' . strlen($editor) . "\n";

$needles = ['lorem', 'Distintivos de nuestra', 'adipisicing', 'dolore magna'];
foreach ($needles as $n) {
	echo "$n: " . substr_count(strtolower($editor), strtolower($n)) . "\n";
}

$pos = stripos($editor, 'Distintivos');
if ($pos === false) {
	$pos = stripos($editor, 'distintivo');
}
if ($pos !== false) {
	echo substr($editor, max(0, $pos - 120), 500) . "\n";
} elseif (stripos($editor, 'lorem') !== false) {
	$pos = stripos($editor, 'lorem');
	echo substr($editor, max(0, $pos - 120), 500) . "\n";
} else {
	echo "start: " . substr($editor, 0, 200) . "\n";
}
