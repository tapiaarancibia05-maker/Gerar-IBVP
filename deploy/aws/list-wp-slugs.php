<?php
require '/var/www/html/wp-load.php';
$pages = get_posts(['post_type' => 'page', 'posts_per_page' => -1, 'post_status' => 'publish']);
$posts = get_posts(['post_type' => 'post', 'posts_per_page' => -1, 'post_status' => 'publish']);
foreach (array_merge($pages, $posts) as $p) {
	echo $p->post_type . "\t" . $p->post_name . "\t" . wp_strip_all_tags(get_the_title($p)) . "\n";
}
