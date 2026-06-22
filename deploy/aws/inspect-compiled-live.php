<?php
require '/var/www/html/wp-load.php';
$compiled_b64 = get_post_meta(5673, 'brizy-compiled-sections', true);
$compiled = base64_decode($compiled_b64, true);
if ($compiled === false || $compiled === '') {
	$compiled = $compiled_b64;
}
echo 'compiled len=' . strlen($compiled) . "\n";

// section uids in compiled
preg_match_all('/data-brz-custom-id=\\\\"([^\\\\"]+)\\\\"/', $compiled, $m);
$ids = array_unique($m[1] ?? []);
echo 'compiled custom ids=' . count($ids) . "\n";
foreach (array_slice($ids, 0, 20) as $id) echo "  $id\n";

foreach (['Evangelizar', 'como-evangelizar', 'Otros', 'Distintivo', 'rvLlKN3eVHpd'] as $needle) {
	echo "$needle=" . (stripos($compiled, $needle) !== false ? 'yes' : 'no') . "\n";
}

// how brizy outputs sections
$html = file_get_contents('http://127.0.0.1/distintivos/');
if (preg_match('/<div class="brz brz-root__container[^"]*">(.*)/s', $html, $root)) {
	$inner = $root[1];
	echo 'root inner len=' . strlen($inner) . "\n";
	echo 'root sections=' . substr_count($inner, 'brz-section') . "\n";
}
