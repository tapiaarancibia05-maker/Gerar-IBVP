<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$rows = $wpdb->get_results("SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key='brizy-project' ORDER BY post_id DESC LIMIT 15");
foreach ($rows as $r) {
	$d = maybe_unserialize($r->meta_value);
	if (!is_array($d) || empty($d['forms'])) continue;
	echo "project post {$r->post_id} forms=" . count($d['forms']) . "\n";
	foreach ($d['forms'] as $fid => $f) {
		echo "  form $fid\n";
		foreach ((array)($f['integrations'] ?? []) as $i) {
			echo "    " . ($i['id'] ?? '?') . ' -> ' . ($i['emailTo'] ?? '(no email)') . ' subject=' . ($i['subject'] ?? '') . "\n";
		}
	}
}
