<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
$body_start = strpos($html, '<body');
$body = substr($html, $body_start);
echo 'body brz-posts=' . substr_count($body, 'brz-posts') . "\n";
echo 'body brz-posts__item=' . substr_count($body, 'brz-posts__item') . "\n";
echo 'body brz-forms2=' . substr_count($body, 'brz-forms2') . "\n";

// extract visible text chunks in main content
if (preg_match('/<div class="brz brz-root__container[^"]*">(.*)<\/div>\s*<\/div>\s*<\/body>/s', $body, $m)) {
	$root = $m[1];
	$text = strip_tags($root);
	$text = preg_replace('/\s+/', ' ', $text);
	echo "visible text sample:\n" . substr($text, 0, 800) . "\n";
}

// list section custom ids in body only
if (preg_match_all('/data-brz-custom-id="([^"]+)"/', $body, $ids)) {
	echo 'section ids in body: ' . implode(', ', array_unique($ids[1])) . "\n";
}

// find brz-posts block in body
$pos = strpos($body, 'brz-posts');
if ($pos !== false) {
	echo "\n--- brz-posts context ---\n";
	echo substr($body, max(0, $pos - 200), 600) . "\n";
}
