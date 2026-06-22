<?php
$raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$data = unserialize($raw);
echo 'keys: ' . implode(', ', array_keys($data['brizy-post'])) . "\n";
foreach (['editor_version','compiler_version','plugin_version','compiler'] as $k) {
	echo "$k=" . ($data['brizy-post'][$k] ?? 'missing') . "\n";
}

require '/var/www/html/wp-load.php';
$post = Brizy_Editor_Post::get(5673);
echo 'loaded compiler_version=' . $post->get_compiler_version() . "\n";
echo 'meta brizy-post-compiler-version=' . get_post_meta(5673, 'brizy-post-compiler-version', true) . "\n";
