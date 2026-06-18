<?php
require '/var/www/html/wp-load.php';

$page_id = 5673;
$storage = unserialize(file_get_contents('/tmp/restore-brizy-5673.ser'));
if (!is_array($storage) || empty($storage['brizy-post'])) {
	echo "invalid restore ser\n";
	exit(1);
}

update_post_meta($page_id, 'brizy', $storage);
update_post_meta($page_id, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
update_post_meta($page_id, 'brizy-need-compile', '0');
update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);
update_post_meta($page_id, 'brizy-post-editor-version', BRIZY_EDITOR_VERSION);
update_post_meta($page_id, 'brizy-post-plugin-version', BRIZY_VERSION);
if (defined('BRIZY_PRO_VERSION')) {
	update_post_meta($page_id, 'brizy-post-pro-plugin-version', BRIZY_PRO_VERSION);
}

echo 'brizy is_array=' . (is_array(get_post_meta($page_id, 'brizy', true)) ? 'yes' : 'no') . "\n";
echo 'editor len=' . strlen((string) Brizy_Editor_Post::get($page_id)->getEditorData()) . "\n";
echo 'compiled len=' . strlen((string) get_post_meta($page_id, 'brizy-compiled-sections', true)) . "\n";
echo 'needs_compile=0' . "\n";
