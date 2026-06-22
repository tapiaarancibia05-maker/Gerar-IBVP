<?php
require '/var/www/html/wp-load.php';
global $wpdb;

function replace_distintivos_lorem(string $editor_json, string $replacement): array {
	$pattern = '/Lorem ipsum dolor sit amet, consectetur adipisicing elit,.*?magna aliqua\./si';
	$count = 0;
	$new = preg_replace($pattern, $replacement, $editor_json, -1, $count);
	return [$new, $count];
}

$pages = [
	5673 => [
		'slug' => 'distintivos',
		'text' => 'Estos distintivos expresan las convicciones bíblicas que guían la enseñanza, el culto y la vida de nuestra congregación. Le invitamos a conocer cada tema con mayor detalle.',
	],
];

foreach ($pages as $page_id => $cfg) {
	$raw = $wpdb->get_var($wpdb->prepare(
		"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
		$page_id
	));
	if (!is_string($raw) || $raw === '') {
		echo "{$cfg['slug']}: sin meta brizy\n";
		continue;
	}

	$data = maybe_unserialize($raw);
	if (!is_array($data) || empty($data['brizy-post']['editor_data'])) {
		echo "{$cfg['slug']}: estructura brizy inválida\n";
		continue;
	}

	$editor_json = base64_decode($data['brizy-post']['editor_data'], true);
	if (!is_string($editor_json) || $editor_json === '') {
		echo "{$cfg['slug']}: editor_data inválido\n";
		continue;
	}

	[$new_json, $count] = replace_distintivos_lorem($editor_json, $cfg['text']);
	if ($count < 1) {
		echo "{$cfg['slug']}: no se encontró Lorem ipsum (count=$count)\n";
		continue;
	}

	$data['brizy-post']['editor_data'] = base64_encode($new_json);
	$serialized = serialize($data);
	$updated = update_post_meta($page_id, 'brizy', $serialized);
	update_post_meta($page_id, 'brizy-need-compile', '1');

	if (class_exists('Brizy_Editor_Post')) {
		try {
			$post = Brizy_Editor_Post::get($page_id);
			$post->compile_page();
			$post->savePost();
			echo "{$cfg['slug']}: reemplazado ($count) y recompilado\n";
		} catch (Throwable $e) {
			echo "{$cfg['slug']}: reemplazado pero compile error: {$e->getMessage()}\n";
		}
	} else {
		echo "{$cfg['slug']}: reemplazado ($count), meta actualizada\n";
	}

	$html = Brizy_Editor_Entity::get($page_id)->getCompiledHtml();
	$has_lorem = stripos($html, 'lorem ipsum') !== false;
	$has_new = str_contains($html, $cfg['text']);
	echo "  verificación lorem=" . ($has_lorem ? 'sí' : 'no') . " nuevo_texto=" . ($has_new ? 'sí' : 'no') . "\n";
}
