<?php
require '/var/www/html/wp-load.php';
$html = file_get_contents('http://127.0.0.1/distintivos/');
$body_start = strpos($html, '<body');
$body = substr($html, $body_start);
echo 'body len=' . strlen($body) . "\n";
echo 'section open tags=' . substr_count($body, '<section') . "\n";

// extract brz-root content length
if (preg_match('/<div class="brz brz-root__container[^"]*">(.*)<\/div>\s*<\/div>\s*<\/body>/s', $html, $m)) {
	echo 'brz-root content len=' . strlen($m[1]) . "\n";
	echo substr(strip_tags($m[1]), 0, 500) . "\n";
}

// category 5
$cat = get_category(5);
echo 'cat5=' . ($cat ? $cat->name . ' slug=' . $cat->slug : 'missing') . "\n";
$posts = get_posts(['category' => 5, 'posts_per_page' => 20, 'post_status' => 'publish']);
echo 'posts in cat5=' . count($posts) . "\n";
foreach ($posts as $p) echo "  {$p->ID} {$p->post_name}\n";
