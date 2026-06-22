<?php
require '/var/www/html/wp-load.php';
$html = file_get_contents('http://127.0.0.1/distintivos/');
echo 'size=' . strlen($html) . "\n";
echo 'sections=' . substr_count($html, 'brz-section') . "\n";
echo 'posts_items=' . substr_count($html, 'brz-posts__item') . "\n";
echo 'como-evangelizar=' . substr_count($html, 'como-evangelizar') . "\n";
echo 'form=' . substr_count($html, 'bMqnwaRe8URe') . "\n";
echo 'brizy_meta=' . strlen((string)get_post_meta(5673, 'brizy', true)) . "\n";
echo 'compiled_meta=' . strlen((string)get_post_meta(5673, 'brizy-compiled-sections', true)) . "\n";

// Find section after hero
if (preg_match_all('/data-brz-custom-id="([^"]+)"/', $html, $m)) {
	echo 'custom_ids=' . count($m[1]) . "\n";
}

if (preg_match_all('/<a[^>]+href="([^"]*distintivo[^"]*)"[^>]*>/i', $html, $links)) {
	echo 'distintivo_links=' . count($links[1]) . "\n";
	foreach (array_slice(array_unique($links[1]), 0, 8) as $l) {
		echo "  $l\n";
	}
}
