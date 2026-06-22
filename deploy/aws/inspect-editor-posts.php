<?php
require '/var/www/html/wp-load.php';
$post = Brizy_Editor_Post::get(5673);
$ed = $post->getEditorData(true);
$json = is_string($ed) ? $ed : json_encode($ed);
echo 'editor len=' . strlen($json) . "\n";
foreach (['Posts', 'PostTitle', 'como-evangelizar', 'category', 'distintivo'] as $n) {
	echo "$n count=" . substr_count($json, $n) . "\n";
}

// find Posts elements
$data = json_decode($json, true);
function walk($node, $depth = 0) {
	if (!is_array($node)) return;
	$type = $node['type'] ?? null;
	if ($type === 'Posts' || $type === 'PostTitle' || ($type === 'Wrapper' && ($node['value']['items'] ?? null))) {
		if ($type === 'Posts') {
			echo "Posts id=" . ($node['value']['_id'] ?? '?') . "\n";
			echo "  " . json_encode($node['value']['config'] ?? $node['value'], JSON_UNESCAPED_UNICODE) . "\n";
		}
	}
	foreach ($node as $k => $v) {
		if (is_array($v)) walk($v, $depth + 1);
	}
}
walk($data);
