<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
if (preg_match_all('/class="brz-posts__item[^"]*"[\s\S]*?<\/div>\s*<\/div>\s*<\/div>/', $html, $items)) {
	echo 'items=' . count($items[0]) . "\n";
	foreach ($items[0] as $i => $item) {
		$text = strip_tags($item);
		$text = preg_replace('/\s+/', ' ', $text);
		echo ($i+1) . ': ' . substr($text, 0, 120) . "\n";
		if (preg_match('/href="([^"]+)"/', $item, $h)) {
			echo '   link: ' . $h[1] . "\n";
		}
	}
} else {
	echo "no items matched\n";
}

// all post links
if (preg_match_all('/href="(https?:\/\/[^"]+\/[^"]+\/)"/', $html, $all)) {
	$uniq = array_unique($all[1]);
	echo "\nunique links sample:\n";
	foreach (array_slice($uniq, 0, 20) as $l) {
		if (stripos($l, 'wp-content') === false && stripos($l, 'distintivos') === false) {
			echo "  $l\n";
		}
	}
}
