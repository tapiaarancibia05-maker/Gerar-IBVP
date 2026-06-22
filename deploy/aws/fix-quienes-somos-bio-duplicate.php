<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 4068;
$slug = 'quienes-somos';

$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
if (!is_string($raw) || $raw === '') {
	echo "{$slug}: sin meta brizy\n";
	exit(1);
}

$data = maybe_unserialize($raw);
if (!is_array($data) || empty($data['brizy-post']['editor_data'])) {
	echo "{$slug}: estructura brizy inválida\n";
	exit(1);
}

$editor_json = base64_decode($data['brizy-post']['editor_data'], true);
if (!is_string($editor_json) || $editor_json === '') {
	echo "{$slug}: editor_data inválido\n";
	exit(1);
}

$before = substr_count($editor_json, 'Vivimos en Chile durante un año');
if ($before < 2) {
	echo "{$slug}: duplicado no detectado (count=$before)\n";
	exit(0);
}

$pattern = '/(nos casamos en Chile en enero del 2005\.<\/span>) <span class=\\\\"brz-cp-color1\\\\">Vivimos en Chile durante un año.*?pensé\.<\/span>/s';
$new_json = preg_replace($pattern, '$1', $editor_json, 1, $count);

if (!is_string($new_json) || $count < 1) {
	echo "{$slug}: no se pudo eliminar duplicado (count=$count)\n";
	exit(1);
}

$after = substr_count($new_json, 'Vivimos en Chile durante un año');
$data['brizy-post']['editor_data'] = base64_encode($new_json);
update_post_meta($page_id, 'brizy', serialize($data));
update_post_meta($page_id, 'brizy-need-compile', '1');

if (class_exists('Brizy_Editor_Post')) {
	try {
		$post = Brizy_Editor_Post::get($page_id);
		$post->compile_page();
		$post->savePost();
		echo "{$slug}: duplicado eliminado y recompilado (before=$before after=$after)\n";
	} catch (Throwable $e) {
		echo "{$slug}: meta actualizada pero compile error: {$e->getMessage()}\n";
	}
} else {
	echo "{$slug}: meta actualizada (before=$before after=$after)\n";
}

$html = Brizy_Editor_Entity::get($page_id)->getCompiledHtml();
$occ = substr_count($html, 'Vivimos en Chile durante un año');
echo "  verificación html occurrences=$occ\n";
