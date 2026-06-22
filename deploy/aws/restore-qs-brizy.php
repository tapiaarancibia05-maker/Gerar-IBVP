<?php
require '/var/www/html/wp-load.php';

$page_id = 4068;
$ser = file_get_contents('/tmp/restore-brizy-4068.ser');
if (!is_string($ser) || $ser === '') {
	echo "missing restore file\n";
	exit(1);
}

$data = @unserialize($ser);
if (!is_array($data)) {
	echo "invalid serialized brizy meta\n";
	exit(1);
}

update_post_meta($page_id, 'brizy', $data);
if (is_readable('/tmp/restore-compiled-4068.ser')) {
	$compiled = file_get_contents('/tmp/restore-compiled-4068.ser');
	if (is_string($compiled) && $compiled !== '') {
		update_post_meta($page_id, 'brizy-compiled-sections', $compiled);
		echo "restored compiled-sections\n";
	}
}
delete_post_meta($page_id, 'brizy-need-compile');

$editor = base64_decode($data['brizy-post']['editor_data'] ?? '', true);
echo 'restored json_len=' . strlen((string) $editor) . "\n";
echo 'minnesota_in_json=' . substr_count((string) $editor, 'Vivimos en Chile durante un año') . "\n";

$html = Brizy_Editor_Entity::get($page_id)->getCompiledHtml();
echo 'compiled_len=' . strlen($html) . "\n";
echo 'compiled_minnesota=' . substr_count($html, 'Vivimos en Chile durante un año') . "\n";
