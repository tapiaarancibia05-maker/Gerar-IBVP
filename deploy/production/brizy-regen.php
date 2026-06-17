<?php
/**
 * Recompila páginas Brizy. Colocar en la raíz de WordPress y ejecutar: php brizy-regen.php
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

foreach ([4068, 5673, 2105] as $id) {
    try {
        update_post_meta($id, Brizy_Editor_Post::BRIZY_POST_NEEDS_COMPILE_KEY, 1);
        $post = Brizy_Editor_Post::get($id);
        $post->compile_page();
        $post->savePost();
        echo "compiled $id\n";
    } catch (Throwable $e) {
        echo "err $id: {$e->getMessage()}\n";
    }
}
