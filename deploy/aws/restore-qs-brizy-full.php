<?php
require '/var/www/html/wp-load.php';

$page_id = 4068;
$manifest = json_decode(file_get_contents('/tmp/brizy-4068-manifest.json'), true);
if (!is_array($manifest)) {
	echo "missing manifest\n";
	exit(1);
}

foreach ($manifest as $key => $b64) {
	if (!is_string($key) || !is_string($b64) || $key === '') {
		continue;
	}
	$raw = base64_decode($b64, true);
	if (!is_string($raw) || $raw === '') {
		echo "skip $key (decode fail)\n";
		continue;
	}

	$value = $raw;
	if ($key === 'brizy' || str_starts_with($raw, 'a:') || str_starts_with($raw, 'O:')) {
		$parsed = @unserialize($raw);
		if (is_array($parsed) || is_object($parsed)) {
			$value = $parsed;
		}
	}

	update_post_meta($page_id, $key, $value);
	$len = is_string($value) ? strlen($value) : strlen(serialize($value));
	echo "restored $key len=$len\n";
}

delete_post_meta($page_id, 'brizy-need-compile');

$data = get_post_meta($page_id, 'brizy', true);
if (is_array($data) && !empty($data['brizy-post']['editor_data'])) {
	$editor = base64_decode($data['brizy-post']['editor_data'], true);
	echo 'json_len=' . strlen((string) $editor) . "\n";
	echo 'minnesota_in_json=' . substr_count((string) $editor, 'Vivimos en Chile durante un año') . "\n";
}

$html = Brizy_Editor_Entity::get($page_id)->getCompiledHtml();
echo 'compiled_len=' . strlen($html) . "\n";
echo 'compiled_minnesota=' . substr_count($html, 'Vivimos en Chile durante un año') . "\n";
