<?php
require '/var/www/html/wp-load.php';

$url = 'http://127.0.0.1/declaracion-ligonier-sobre-cristologia/';
$html = file_get_contents($url);

echo 'len=' . strlen($html) . "\n";
foreach ([
	'ibvp-header', 'ibvp-has-site-header', 'brz-root', 'ibvp-sermon-grid', 'ibvp-article-grid',
	'bt5v1jjZxLQv', 'z_n5VgQZMA4T', 'kGHT5hOqKu67', 'aF4d9v1ftvXm', 'qANUWq_9obBX',
	'gtw4v7CTwkNS', 'uufYFoPLjCmN', 'g5JfzfCjIQjx', 'qQ5E1NTpcpDP', 'zCi2gYCSMLQ7',
	'Lorem ipsum', '548 Kacey', 'Teatro IPA', 'w8CcVM02XO7Y',
	'consulta o conocer mejor', 'Condell+1345', 'Condell%201345',
] as $needle) {
	echo $needle . '=' . (stripos($html, $needle) !== false ? 'yes' : 'no') . "\n";
}

$post = get_page_by_path('declaracion-ligonier-sobre-cristologia', OBJECT, 'post');
if ($post) {
	echo "post_id={$post->ID}\n";
	echo 'brizy_enabled=' . get_post_meta($post->ID, 'brizy_enabled', true) . "\n";
	echo 'brizy_post_uid=' . get_post_meta($post->ID, 'brizy_post_uid', true) . "\n";
}

if (preg_match_all('/data-brz-custom-id="([^"]+)"/', $html, $m)) {
	$ids = array_unique($m[1]);
	echo 'custom_ids=' . count($ids) . "\n";
	echo implode("\n", $ids) . "\n";
}

echo 'post_content_start=' . substr(get_post_field('post_content', $post->ID), 0, 120) . "\n";

$brizy = apply_filters('brizy_content', get_post_field('post_content', $post->ID), $post);
echo 'brizy_content_len=' . strlen($brizy) . "\n";
echo 'brizy_has_brz_root=' . (strpos($brizy, 'brz-root') !== false ? 'yes' : 'no') . "\n";
echo 'brizy_has_sermon=' . (strpos($brizy, 'ibvp-sermon-grid') !== false ? 'yes' : 'no') . "\n";
echo 'brizy_has_ultimos_sermones=' . (stripos($brizy, 'Últimos Sermones') !== false || stripos($brizy, 'ltimos Sermones') !== false ? 'yes' : 'no') . "\n";

if (stripos($html, 'Últimos') !== false) {
	echo "http_has_ultimos=yes\n";
}

$pos = strpos($html, 'data-brz-custom-id="ifG7uSbsVs0m"');
if ($pos !== false) {
	echo 'contact_snippet=' . substr($html, max(0, $pos - 50), 1200) . "\n";
} else {
	echo "contact_id_not_found\n";
}
