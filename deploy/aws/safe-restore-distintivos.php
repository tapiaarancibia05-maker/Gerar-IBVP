<?php
require '/var/www/html/wp-load.php';
$page_id = 5673;

$brizy_raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$compiled_raw = file_get_contents('/tmp/restore-compiled-5673.ser');
update_post_meta($page_id, 'brizy', $brizy_raw);
update_post_meta($page_id, 'brizy-compiled-sections', $compiled_raw);
update_post_meta($page_id, 'brizy-need-compile', '0');

// Set versions without savePost()
update_post_meta($page_id, 'brizy-compiler-version', BRIZY_EDITOR_VERSION);
update_post_meta($page_id, 'brizy-editor-version', BRIZY_EDITOR_VERSION);
update_post_meta($page_id, 'brizy-plugin-version', BRIZY_VERSION);
if (defined('BRIZY_PRO_VERSION')) {
	update_post_meta($page_id, 'brizy-pro-plugin-version', BRIZY_PRO_VERSION);
}

echo 'before http brizy=' . strlen((string)get_post_meta($page_id, 'brizy', true)) . "\n";

$html = file_get_contents('http://127.0.0.1/distintivos/');
echo 'after http brizy=' . strlen((string)get_post_meta($page_id, 'brizy', true)) . "\n";
echo 'body sections=' . substr_count(substr($html, strpos($html, '<body')), 'brz-section') . "\n";
echo 'body posts=' . substr_count(substr($html, strpos($html, '<body')), 'brz-posts__item') . "\n";
