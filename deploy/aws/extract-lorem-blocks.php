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

preg_match_all('/Lorem ipsum.{0,400}/i', $editor_json, $matches);
echo 'lorem blocks: ' . count($matches[0]) . "\n";
foreach ($matches[0] as $i => $m) {
	echo "[$i] " . substr($m, 0, 350) . "\n---\n";
}
