<?php
require '/var/www/html/wp-load.php';
$page_id = 5673;
update_post_meta($page_id, 'brizy', unserialize(file_get_contents('/tmp/restore-brizy-5673.ser')));
update_post_meta($page_id, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
update_post_meta($page_id, 'brizy-need-compile', '0');
update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);

function block_count() {
	$c = get_post_meta(5673, 'brizy-compiled-sections', true);
	$j = json_decode(base64_decode($c, true), true);
	return count($j['blocks'] ?? []);
}

echo 'blocks before http=' . block_count() . "\n";
file_get_contents('http://127.0.0.1/distintivos/');
echo 'blocks after http=' . block_count() . "\n";

$j = json_decode(base64_decode(get_post_meta(5673, 'brizy-compiled-sections', true), true), true);
foreach ($j['blocks'] as $i => $b) {
	echo " block $i id={$b['id']} html_len=" . strlen($b['html'] ?? '') . "\n";
}
