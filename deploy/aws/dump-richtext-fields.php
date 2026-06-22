<?php
$raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$data = unserialize($raw);
$editor_json = base64_decode($data['brizy-post']['editor_data'], true);

function find_richtext_texts($items, $path = '') {
	$out = [];
	foreach ($items as $i => $item) {
		$p = $path . '/' . ($item['type'] ?? '?');
		if (($item['type'] ?? '') === 'RichText' && isset($item['value']['text'])) {
			$out[] = ['path' => $p, 'text' => $item['value']['text']];
		}
		if (!empty($item['value']['items'])) {
			$out = array_merge($out, find_richtext_texts($item['value']['items'], $p));
		}
	}
	return $out;
}

$editor = json_decode($editor_json, true);
$texts = find_richtext_texts($editor['items']);
echo 'richtext count=' . count($texts) . "\n";
foreach (array_slice($texts, 0, 4) as $t) {
	echo "----\n{$t['path']}\n";
	echo substr($t['text'], 0, 500) . "\n";
}
