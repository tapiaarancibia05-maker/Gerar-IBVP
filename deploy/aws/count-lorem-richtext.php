<?php
require '/var/www/html/wp-load.php';

$raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$data = maybe_unserialize($raw);
$editor = json_decode(base64_decode($data['brizy-post']['editor_data'], true), true);

$hits = [];
$section = 0;
$walker = function ($items, $path) use (&$walker, &$hits, &$section) {
	foreach ($items as $i => $item) {
		$p = $path . '/' . ($item['type'] ?? '?') . "[$i]";
		if (($item['type'] ?? '') === 'Section') {
			$section++;
		}
		if (($item['type'] ?? '') === 'RichText') {
			$text = $item['value']['text'] ?? '';
			if (stripos($text, 'lorem') !== false) {
				$hits[] = ['section' => $section, 'path' => $p, 'preview' => substr(strip_tags($text), 0, 100)];
			}
		}
		if (!empty($item['value']['items'])) {
			$walker($item['value']['items'], $p);
		}
	}
};
$walker($editor['items'], 'root');
foreach ($hits as $h) {
	echo "section={$h['section']} {$h['path']}\n  {$h['preview']}\n";
}
