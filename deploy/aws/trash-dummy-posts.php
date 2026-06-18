<?php
/**
 * Mueve a la papelera entradas demo Lorem Ipsum. No borra medios/imágenes.
 */
require '/var/www/html/wp-load.php';

if (!function_exists('wp_trash_post')) {
	fwrite(STDERR, "wp_trash_post no disponible\n");
	exit(1);
}

$patterns = [
	'at vero',
	'neque porro',
	'sed ut perspiciatis',
	'lorem ipsum',
	'blanditiis',
	'perspiciatis',
];

$posts = get_posts([
	'post_type'      => 'post',
	'posts_per_page' => -1,
	'post_status'    => ['publish', 'draft', 'pending', 'future', 'private'],
]);

$trashed = 0;
foreach ($posts as $post) {
	$haystack = strtolower($post->post_title . ' ' . $post->post_content . ' ' . $post->post_name);
	$is_dummy = false;
	foreach ($patterns as $pat) {
		if (str_contains($haystack, $pat)) {
			$is_dummy = true;
			break;
		}
	}

	if (!$is_dummy) {
		continue;
	}

	$result = wp_trash_post($post->ID);
	if ($result) {
		$trashed++;
		printf("trashed %d | %s\n", $post->ID, $post->post_name);
	} else {
		printf("FAILED %d | %s\n", $post->ID, $post->post_name);
	}
}

echo "Total en papelera: $trashed\n";

// Verificación rápida
$still = get_posts([
	'post_type'      => 'post',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
]);
$dummy_left = 0;
foreach ($still as $post) {
	$haystack = strtolower($post->post_title . ' ' . $post->post_content . ' ' . $post->post_name);
	foreach ($patterns as $pat) {
		if (str_contains($haystack, $pat)) {
			$dummy_left++;
			break;
		}
	}
}
echo "Relleno aún publicado: $dummy_left\n";
