<?php
require '/var/www/html/wp-load.php';
foreach (['brizy', 'brizy-post'] as $k) {
	$v = get_post_meta(5673, $k, true);
	echo "$k len=" . strlen((string)$v) . " type=" . gettype($v) . "\n";
	if (is_array($v)) {
		echo "  keys=" . implode(',', array_keys($v)) . "\n";
		if (isset($v['editor_data'])) echo "  editor_data len=" . strlen((string)$v['editor_data']) . "\n";
	}
}

$post = Brizy_Editor_Post::get(5673);
echo 'post compiler=' . $post->get_compiler_version() . "\n";
echo 'editor data len=' . strlen((string)$post->getEditorData()) . "\n";
