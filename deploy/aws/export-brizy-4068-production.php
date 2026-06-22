<?php
/**
 * Subir temporalmente a producción, ejecutar una vez y borrar.
 * GET ?key=ibvp-export-4068
 */
header('Content-Type: text/plain; charset=utf-8');

if (($_GET['key'] ?? '') !== 'ibvp-export-4068') {
	http_response_code(403);
	echo "forbidden\n";
	exit;
}

require __DIR__ . '/wp-load.php';
global $wpdb;

$page_id = 4068;
$keys = $wpdb->get_col($wpdb->prepare(
	"SELECT meta_key FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s ORDER BY meta_key",
	$page_id,
	'brizy%'
));
$out = [];

foreach ($keys as $key) {
	$val = $wpdb->get_var($wpdb->prepare(
		"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s",
		$page_id,
		$key
	));
	if (is_string($val) && $val !== '') {
		$out[$key] = base64_encode($val);
	}
}

echo json_encode($out, JSON_UNESCAPED_UNICODE);
