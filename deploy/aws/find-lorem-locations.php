<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);

foreach (['brizy', 'brizy-compiled-sections'] as $key) {
	$raw = $wpdb->get_var($wpdb->prepare(
		"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s",
		$page_id,
		$key
	));
	if (!is_string($raw)) {
		continue;
	}
	$count = substr_count(strtolower($raw), 'lorem ipsum');
	echo "$key: len=" . strlen($raw) . " lorem=$count\n";
	if ($count > 0) {
		$pos = stripos($raw, 'lorem ipsum');
		echo substr($raw, max(0, $pos - 100), 400) . "\n---\n";
	}
}

$entity = Brizy_Editor_Entity::get($page_id);
$html = $entity->getCompiledHtml();
echo "compiled html lorem=" . substr_count(strtolower($html), 'lorem ipsum') . "\n";

// Unserialize brizy editor data
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
if (is_array($data)) {
	$json = json_encode($data);
	echo "unserialized json lorem=" . substr_count(strtolower($json), 'lorem ipsum') . "\n";
	if (stripos($json, 'lorem') !== false) {
		$pos = stripos($json, 'lorem');
		echo substr($json, max(0, $pos - 80), 300) . "\n";
	}
}
