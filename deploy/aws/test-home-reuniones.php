<?php
require '/var/www/html/wp-load.php';

$html = file_get_contents('http://127.0.0.1/');
echo 'is_front=' . (is_front_page() ? 'yes' : 'no') . "\n";
echo 'elq=' . substr_count($html, 'elqZjWfSxFLX') . "\n";
echo 'estudio=' . substr_count($html, 'Estudio') . "\n";
echo 'ibvp=' . substr_count($html, 'ibvpEstudio') . "\n";

$pattern = '/(data-brz-custom-id="bmj3ASYMHBQA"[\s\S]*?<a class="brz-a brz-container-link"[^>]*><\/a><\/div>)(\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/section>)/';
echo 'regex=' . (preg_match($pattern, $html, $m) ? 'match len=' . strlen($m[0]) : 'no') . "\n";

// via the_content filter
$post = get_post((int) get_option('page_on_front'));
if ($post) {
	$filtered = apply_filters('the_content', $post->post_content);
	echo 'filtered_estudio=' . substr_count($filtered, 'Estudio') . "\n";
	echo 'filtered_ibvp=' . substr_count($filtered, 'ibvpEstudio') . "\n";
	echo 'content_has_brz=' . (strpos($post->post_content, 'brz-root') !== false ? 'yes' : 'no') . "\n";
}
