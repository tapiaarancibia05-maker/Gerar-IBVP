<?php
/**
 * Recompila páginas Brizy (modo seguro para producción).
 * Colocar en la raíz de WordPress: php brizy-regen.php
 *
 * La página 5673 (distintivos) NO usa savePost() — ver BITACORA.md.
 */
$wpRoot = __DIR__;
if (!is_file($wpRoot . '/wp-load.php')) {
	fwrite(STDERR, "Ejecutar desde la raíz de WordPress.\n");
	exit(1);
}

define('WP_USE_THEMES', false);
require $wpRoot . '/wp-load.php';

if (!class_exists('Brizy_Editor_Post')) {
	fwrite(STDERR, "Brizy_Editor_Post missing\n");
	exit(1);
}

$pages = [
	4068 => ['label' => 'quienes-somos', 'safe_save' => true],
	5673 => ['label' => 'distintivos', 'safe_save' => false],
	2105 => ['label' => 'sermones', 'safe_save' => true],
	5711 => ['label' => 'articulos', 'safe_save' => true],
];

foreach ($pages as $id => $config) {
	if (!$config['safe_save']) {
		update_post_meta($id, 'brizy-need-compile', '0');
		echo "skip $id ({$config['label']}) — solo meta version\n";
		continue;
	}
	try {
		update_post_meta($id, Brizy_Editor_Post::BRIZY_POST_NEEDS_COMPILE_KEY, 1);
		$post = Brizy_Editor_Post::get($id);
		$post->compile_page();
		$post->savePost();
		echo "compiled $id ({$config['label']})\n";
	} catch (Throwable $e) {
		echo "err $id: {$e->getMessage()}\n";
	}
}
