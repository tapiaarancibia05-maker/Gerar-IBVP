<?php
require '/var/www/html/wp-load.php';

$posts = get_posts([
	'post_type'      => 'post',
	'posts_per_page' => -1,
	'post_status'    => 'any',
	'orderby'        => 'date',
	'order'          => 'DESC',
]);

$patterns = [
	'at vero',
	'neque porro',
	'sed ut perspiciatis',
	'lorem ipsum',
	'blanditiis',
	'perspiciatis',
];

echo "=== Posts de relleno (Lorem Ipsum) ===\n";
$dummy = 0;
foreach ($posts as $p) {
	$haystack = strtolower($p->post_title . ' ' . $p->post_content . ' ' . $p->post_name);
	$is_dummy = false;
	foreach ($patterns as $pat) {
		if (str_contains($haystack, $pat)) {
			$is_dummy = true;
			break;
		}
	}
	if ($is_dummy) {
		$dummy++;
		printf(
			"%d | %s | %s | status=%s\n",
			$p->ID,
			$p->post_name,
			mb_substr($p->post_title, 0, 55),
			$p->post_status
		);
	}
}

echo "\nTotal relleno: $dummy\n";
echo "\n=== Posts reales (distintivos / declaraciones) ===\n";
foreach ($posts as $p) {
	$haystack = strtolower($p->post_title . ' ' . $p->post_content . ' ' . $p->post_name);
	$is_dummy = false;
	foreach ($patterns as $pat) {
		if (str_contains($haystack, $pat)) {
			$is_dummy = true;
			break;
		}
	}
	if (!$is_dummy && $p->post_status === 'publish') {
		printf("%d | %s | %s\n", $p->ID, $p->post_name, mb_substr($p->post_title, 0, 55));
	}
}
