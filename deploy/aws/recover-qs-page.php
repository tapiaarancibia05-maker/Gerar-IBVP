<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 4068;

delete_post_meta($page_id, 'brizy-need-compile');
update_post_meta($page_id, Brizy_Editor_Post::BRIZY_POST_NEEDS_COMPILE_KEY, 0);

$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
$j = base64_decode($data['brizy-post']['editor_data'], true);
echo 'json_minnesota=' . substr_count($j, 'Vivimos en Chile durante un año') . "\n";

$compiled = get_post_meta($page_id, 'brizy-post-compiled', true);
echo 'compiled_meta=' . (is_string($compiled) && $compiled !== '' ? strlen($compiled) : 'empty') . "\n";

$code = curl_get('http://127.0.0.1/quienes-somos/');
echo 'http=' . (strpos($code, '500') !== false ? 'check' : 'ok') . ' len=' . strlen($code) . "\n";
echo 'minnesota_in_html=' . substr_count($code, 'Vivimos en Chile durante un año') . "\n";

function curl_get(string $url): string {
	$ch = curl_init($url);
	curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true]);
	$body = curl_exec($ch);
	curl_close($ch);
	return is_string($body) ? $body : '';
}
