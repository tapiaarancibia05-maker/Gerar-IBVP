<?php
require '/var/www/html/wp-load.php';

echo 'shortcodes-ultimate: ' . (is_plugin_active('shortcodes-ultimate/shortcodes-ultimate.php') ? 'active' : 'inactive') . PHP_EOL;

global $wpdb;
$rows = $wpdb->get_results(
	"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = 'brizy' AND meta_value LIKE '%su_button%' LIMIT 20"
);
echo 'posts with su_button: ' . count($rows) . PHP_EOL;
foreach ($rows as $row) {
	echo '  post_id=' . $row->post_id . PHP_EOL;
}

if (shortcode_exists('su_button')) {
	echo 'su_button shortcode: registered' . PHP_EOL;
	$test = do_shortcode('[su_button url="' . home_url('/wp-content/uploads/2021/01/Divorcio-y-Nuevo-Matrimonio.pdf') . '" style="flat" background="#4c82ab"]Descargar[/su_button]');
	echo 'sample output length: ' . strlen($test) . PHP_EOL;
	echo substr($test, 0, 200) . PHP_EOL;
} else {
	echo 'su_button shortcode: NOT registered' . PHP_EOL;
}
