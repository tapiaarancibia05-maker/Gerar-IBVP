<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$compiled_raw = file_get_contents('/tmp/restore-compiled-5673.ser');
$wpdb->update(
	$wpdb->postmeta,
	['meta_value' => $compiled_raw],
	['post_id' => 5673, 'meta_key' => 'brizy-compiled-sections']
);
update_post_meta(5673, 'brizy-need-compile', '0');

$html = Brizy_Editor_Entity::get(5673)->getCompiledHtml();
echo 'restored html_len=' . strlen($html) . ' lorem=' . (stripos($html, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
