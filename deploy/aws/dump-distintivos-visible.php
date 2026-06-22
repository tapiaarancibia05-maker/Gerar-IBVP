<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
$body = substr($html, strpos($html, '<body'));
$text = strip_tags($body);
$text = preg_replace('/\s+/', ' ', $text);
echo substr($text, 0, 1500) . "\n\n---\n";

preg_match_all('/<section[^>]*data-brz-custom-id="([^"]*)"/', $body, $secs);
echo 'sections with id: ' . count($secs[1]) . "\n";
foreach ($secs[1] as $id) echo "  $id\n";

preg_match_all('/href="(http[^"]+)"/', $body, $links);
$article_links = array_filter($links[1], fn($u) => !str_contains($u, 'wp-content') && !str_contains($u, 'feed') && !str_contains($u, 'wp-json') && !str_contains($u, '#'));
echo "\narticle-like links:\n";
foreach (array_slice(array_unique($article_links), 0, 15) as $l) echo "  $l\n";

echo "\nbrz-posts in body=" . substr_count($body, 'brz-posts') . "\n";
echo "brz-wp-post in body=" . substr_count($body, 'brz-wp') . "\n";
