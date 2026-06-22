<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 4068;
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
$j = base64_decode($data['brizy-post']['editor_data'], true);
echo 'json_len=' . strlen($j) . "\n";
echo 'minnesota=' . substr_count($j, 'Vivimos en Chile durante un año') . "\n";
echo 'qDI=' . (strpos($j, 'qDIppkGyZkFL') !== false ? 'yes' : 'no') . "\n";

try {
	$html = Brizy_Editor_Entity::get($page_id)->getCompiledHtml();
	echo 'compiled_len=' . strlen($html) . "\n";
	echo 'compiled_minnesota=' . substr_count($html, 'Vivimos en Chile durante un año') . "\n";
} catch (Throwable $e) {
	echo 'compiled_err=' . $e->getMessage() . "\n";
}
