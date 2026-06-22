<?php
/**
 * Exporta postmeta brizy% de una página. Uso lab: php export-brizy-page.php 5673 > out.json
 */
declare(strict_types=1);

require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 0);
if ($page_id <= 0) {
	fwrite(STDERR, "usage: php export-brizy-page.php PAGE_ID\n");
	exit(1);
}

$keys = $wpdb->get_col($wpdb->prepare(
	"SELECT meta_key FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s ORDER BY meta_key",
	$page_id,
	'brizy%'
));

$out = ['page_id' => $page_id, 'meta' => []];
foreach ($keys as $key) {
	$val = $wpdb->get_var($wpdb->prepare(
		"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s",
		$page_id,
		$key
	));
	if (!is_string($val) || $val === '') {
		continue;
	}
	$out['meta'][$key] = base64_encode($val);
}

echo json_encode($out, JSON_UNESCAPED_UNICODE);
