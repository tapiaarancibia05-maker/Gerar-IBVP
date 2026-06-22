<?php
require '/var/www/html/wp-load.php';

$posts = get_posts([
	'post_type' => 'post',
	'post_status' => 'publish',
	'posts_per_page' => 10,
	'orderby' => 'date',
	'order' => 'DESC',
]);

echo "latest_posts=" . count($posts) . "\n";
foreach ($posts as $p) {
	$thumb = get_the_post_thumbnail_url($p->ID, 'medium');
	$cats = wp_get_post_categories($p->ID, ['fields' => 'names']);
	echo $p->ID . '|' . $p->post_date . '|' . $p->post_name . '|' . $p->post_title . '|thumb=' . ($thumb ?: 'none') . '|cats=' . implode(',', $cats) . "\n";
}

$cats = get_categories(['hide_empty' => false]);
echo "categories=" . count($cats) . "\n";
foreach ($cats as $c) {
	echo 'CAT:' . $c->term_id . '|' . $c->slug . '|' . $c->name . "\n";
}

$html = file_get_contents('http://127.0.0.1/');
foreach (['uufYFoPLjCmN', 'j5zJTap1Y93Q', 'aF4d9v1ftvXm', 'lsm4kDxQ6Rmf', 'brz-posts__item', 'Declaración Doctrinal'] as $needle) {
	echo $needle . '=' . (stripos($html, $needle) !== false ? 'yes' : 'no') . "\n";
}

if (preg_match_all('/data-brz-custom-id="(uufYFoPLjCmN|g5JfzfCjIQjx|[^"]+)"[^>]*>[\s\S]{0,3000}?brz-posts/s', $html, $m, PREG_SET_ORDER)) {
	foreach ($m as $match) {
		echo 'posts_near=' . $match[1] . "\n";
	}
}

if (preg_match('/data-brz-custom-id="g5JfzfCjIQjx"[\s\S]{0,500}/', $html, $m)) {
	echo "snippet_after_divider=" . $m[0] . "\n";
}

$html_qs = file_get_contents('http://127.0.0.1/quienes-somos/');
echo 'qs_j5z=' . (stripos($html_qs, 'j5zJTap1Y93Q') !== false ? 'yes' : 'no') . "\n";
echo 'qs_nh967=' . (stripos($html_qs, 'nh967PyjduzB') !== false ? 'yes' : 'no') . "\n";
