<?php
require '/var/www/html/wp-load.php';
$html = file_get_contents('http://127.0.0.1/distintivos/');
$body_start = strpos($html, '<body');
$head = substr($html, 0, $body_start);
$body = substr($html, $body_start);
echo 'head brz-section=' . substr_count($head, 'brz-section') . "\n";
echo 'body brz-section=' . substr_count($body, 'brz-section') . "\n";
echo 'body brz-section class tags=' . preg_match_all('/<section[^>]*class="[^"]*brz-section/', $body) . "\n";

// dump section structure in body
if (preg_match_all('/<section[^>]*data-brz-custom-id="([^"]*)"[^>]*>/', $body, $m)) {
	echo 'body section custom ids: ' . count($m[1]) . "\n";
	foreach ($m[1] as $id) echo "  $id\n";
}

$compiled = base64_decode(get_post_meta(5673, 'brizy-compiled-sections', true), true);
echo 'compiled sections count=' . substr_count($compiled, 'brz-section') . "\n";
echo 'compiled posts=' . substr_count($compiled, 'brz-posts') . "\n";

// decode brizy editor
$brizy = base64_decode(file_get_contents('/tmp/restore-brizy-5673.ser'), true);
echo 'editor items type posts=' . substr_count($brizy, '"type":"Posts"') . "\n";
echo 'editor sections=' . substr_count($brizy, '"type":"Section"') . "\n";
