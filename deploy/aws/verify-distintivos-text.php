<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$raw = $wpdb->get_var("SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id=5673 AND meta_key='brizy'");
$data = maybe_unserialize($raw);
$editor = json_decode(base64_decode($data['brizy-post']['editor_data'], true), true);

$section = 0;
$walk = function ($items) use (&$walk, &$section) {
	foreach ($items as $item) {
		if (($item['type'] ?? '') === 'Section') {
			$section++;
		}
		if (($item['type'] ?? '') === 'RichText' && $section === 1) {
			$text = $item['value']['text'] ?? '';
			echo "section1 richtext: " . substr(strip_tags($text), 0, 200) . "\n";
		}
		if (!empty($item['value']['items'])) {
			$walk($item['value']['items']);
		}
	}
};
$walk($editor['items']);

$html = Brizy_Editor_Entity::get(5673)->getCompiledHtml();
if (preg_match('/Distintivos de nuestra Iglesia.{0,800}/s', $html, $m)) {
	echo "compiled: " . substr(strip_tags($m[0]), 0, 300) . "\n";
}
echo "lorem in compiled: " . (stripos($html, 'lorem') !== false ? 'yes' : 'no') . "\n";
