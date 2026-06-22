<?php
require '/var/www/html/wp-load.php';

$posts = get_posts([
	'post_type'      => 'post',
	'posts_per_page' => 50,
	'post_status'    => 'publish',
	'orderby'        => 'title',
	'order'          => 'ASC',
]);

$dir = '/var/www/html/wp-content/uploads/2021/01/';
$pdfs = glob($dir . '*.pdf');

echo "PDF files:\n";
foreach ($pdfs as $pdf) {
	echo '  ' . basename($pdf) . "\n";
}

echo "\nPosts:\n";
foreach ($posts as $post) {
	$has_brizy = (string) get_post_meta($post->ID, 'brizy_post_uid', true) !== '';
	echo sprintf("  %d %-40s brizy=%s\n", $post->ID, $post->post_name, $has_brizy ? 'yes' : 'no');
}
