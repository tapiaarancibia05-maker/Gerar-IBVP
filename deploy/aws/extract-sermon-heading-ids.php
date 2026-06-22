<?php
require '/var/www/html/wp-load.php';

$pages = [
	'home' => 'http://127.0.0.1/',
	'quienes-somos' => 'http://127.0.0.1/quienes-somos/',
	'distintivos' => 'http://127.0.0.1/distintivos/',
];

foreach ($pages as $name => $url) {
	$html = file_get_contents($url);
	echo "=== $name ===\n";
	if (preg_match_all('/data-brz-custom-id="([^"]+)"[^>]*>[\s\S]{0,800}?Últimos[^<]*/u', $html, $m)) {
		foreach ($m[1] as $i => $id) {
			echo "  block=$id\n";
		}
	}
	preg_match_all('/<p[^>]*>[\s\S]*?Últimos[^<]*<\/span><\/p>/u', $html, $titles);
	foreach ($titles[0] as $t) {
		$text = strip_tags($t);
		if (preg_match('/data-brz-custom-id="([^"]+)"/', $t, $idm)) {
			// skip
		}
		echo '  title=' . trim($text) . "\n";
	}
	if (preg_match_all('/data-brz-custom-id="([^"]+)"[^>]*>\s*<div data-brz-translate-text="1"><p[^>]*><span[^>]*>Últimos[^<]*/u', $html, $blocks)) {
		foreach ($blocks[1] as $id) {
			echo "  heading_id=$id\n";
		}
	}
	// simpler: find custom ids near Ultimos text
	$offset = 0;
	while (($pos = stripos($html, 'Últimos', $offset)) !== false) {
		$chunk = substr($html, max(0, $pos - 400), 500);
		if (preg_match('/data-brz-custom-id="([^"]+)"/', $chunk, $idm)) {
			$snippet = substr($html, $pos, 40);
			echo "  near: {$idm[1]} => $snippet\n";
		}
		$offset = $pos + 10;
	}
	echo "\n";
}
