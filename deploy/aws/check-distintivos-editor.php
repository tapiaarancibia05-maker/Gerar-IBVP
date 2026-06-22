<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 5673;
$rows = $wpdb->get_results($wpdb->prepare(
	"SELECT meta_key, LENGTH(meta_value) AS len FROM {$wpdb->postmeta} WHERE post_id = %d ORDER BY meta_key",
	$page_id
));

foreach ($rows as $row) {
	echo "{$row->meta_key} len={$row->len}\n";
}

$editor = get_post_meta($page_id, 'brizy', true);
if (is_string($editor) && $editor !== '') {
	echo "brizy meta has lorem: " . (stripos($editor, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
}

// Search brizy storage table if exists
$table = $wpdb->prefix . 'brizy_posts';
$exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table));
if ($exists === $table) {
	$row = $wpdb->get_row($wpdb->prepare("SELECT LENGTH(data) AS len, data FROM $table WHERE wp_post_id = %d", $page_id));
	if ($row) {
		echo "brizy_posts data len={$row->len} lorem=" . (stripos($row->data, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
		if (preg_match('/"text":"([^"]{0,300})"/i', $row->data, $m)) {
			echo "sample text field: " . substr($m[1], 0, 200) . "\n";
		}
	}
}

// Extract surrounding context from compiled html
$entity = Brizy_Editor_Entity::get($page_id);
$html = $entity->getCompiledHtml();
if (preg_match('/Distintivos de nuestra Iglesia.{0,800}/s', $html, $m)) {
	$snippet = strip_tags($m[0]);
	$snippet = preg_replace('/\s+/', ' ', $snippet);
	echo "after title: " . substr($snippet, 0, 350) . "\n";
}
