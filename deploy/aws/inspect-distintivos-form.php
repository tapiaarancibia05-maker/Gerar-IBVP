<?php
require '/var/www/html/wp-load.php';

$page_id = 5673;
$post = Brizy_Editor_Post::get($page_id);
$editor = $post->getEditorData(true);
$json = is_string($editor) ? $editor : json_encode($editor);

// Find form bMqnwaRe8URe in editor JSON
function find_form($node, &$found = []) {
	if (!is_array($node)) {
		return;
	}
	if (($node['type'] ?? '') === 'Form2' || ($node['value']['_id'] ?? '') === 'bMqnwaRe8URe') {
		if (($node['value']['_id'] ?? '') === 'bMqnwaRe8URe' || str_contains(json_encode($node), 'bMqnwaRe8URe')) {
			$found[] = $node;
		}
	}
	foreach ($node as $v) {
		if (is_array($v)) {
			find_form($v, $found);
		}
	}
}

$data = json_decode($json, true);
$forms = [];
find_form($data, $forms);

echo "forms found=" . count($forms) . "\n\n";
foreach ($forms as $i => $form) {
	echo "=== FORM $i ===\n";
	$val = $form['value'] ?? $form;
	echo json_encode($val, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
}

// Also check compiled HTML form attributes
$html = file_get_contents('http://127.0.0.1/distintivos/');
if (preg_match('/data-brz-form-id="bMqnwaRe8URe"[^>]*action="([^"]+)"/', $html, $m)) {
	echo "\nform action=" . html_entity_decode($m[1]) . "\n";
}
if (preg_match('/data-brz-custom-id="bMqnwaRe8URe"[\s\S]*?data-brz-success="([^"]+)"/', $html, $m)) {
	echo "success msg=" . html_entity_decode($m[1]) . "\n";
}
