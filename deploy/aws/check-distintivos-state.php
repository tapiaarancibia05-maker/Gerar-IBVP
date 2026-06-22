<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 5673;
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
echo 'brizy meta len=' . strlen((string)$raw) . "\n";
$data = maybe_unserialize($raw);
echo 'unserialize ok: ' . (is_array($data) ? 'yes' : 'no') . "\n";
if (is_array($data)) {
	$ed = $data['brizy-post']['editor_data'] ?? '';
	echo 'editor_data len=' . strlen($ed) . "\n";
}

$entity = Brizy_Editor_Entity::get($page_id);
$html = $entity->getCompiledHtml();
echo 'compiled len=' . strlen($html) . "\n";
echo 'has distintivos title: ' . (stripos($html, 'Distintivos de nuestra') !== false ? 'yes' : 'no') . "\n";
echo 'has lorem: ' . (stripos($html, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
if (preg_match('/Distintivos de nuestra Iglesia.{0,400}/s', $html, $m)) {
	echo strip_tags($m[0]) . "\n";
}
