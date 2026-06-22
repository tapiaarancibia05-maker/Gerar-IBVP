<?php
require '/var/www/html/wp-load.php';

$raw = file_get_contents('/tmp/restore-brizy-5673.ser');
echo 'restore ser len=' . strlen($raw) . "\n";
$decoded = base64_decode($raw, true);
echo 'decoded len=' . strlen((string)$decoded) . "\n";
echo 'decoded start=' . substr((string)$decoded, 0, 80) . "\n";

// find a working brizy page
$pages = get_posts(['post_type' => 'page', 'posts_per_page' => 20, 'meta_key' => 'brizy_enabled', 'meta_value' => '1']);
foreach ($pages as $p) {
	$bp = get_post_meta($p->ID, 'brizy-post', true);
	if (is_array($bp) && !empty($bp['editor_data'])) {
		echo "working page {$p->ID} {$p->post_name} editor_len=" . strlen($bp['editor_data']) . " keys=" . implode(',', array_keys($bp)) . "\n";
		break;
	}
}
