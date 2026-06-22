<?php
require '/var/www/html/wp-load.php';

$page_id = 5673;
$brizy_raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$compiled_raw = file_get_contents('/tmp/restore-compiled-5673.ser');
update_post_meta($page_id, 'brizy', $brizy_raw);
update_post_meta($page_id, 'brizy-compiled-sections', $compiled_raw);
update_post_meta($page_id, 'brizy-need-compile', '0');

if (defined('BRIZY_EDITOR_VERSION')) {
	update_post_meta($page_id, 'brizy-post-editor-version', BRIZY_EDITOR_VERSION);
	update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);
}
if (defined('BRIZY_VERSION')) {
	update_post_meta($page_id, 'brizy-post-plugin-version', BRIZY_VERSION);
}
if (defined('BRIZY_PRO_VERSION')) {
	update_post_meta($page_id, 'brizy-post-pro-plugin-version', BRIZY_PRO_VERSION);
}

$post = Brizy_Editor_Post::get($page_id);
$compiler = new Brizy_Editor_Compiler(
	Brizy_Editor_Project::get(),
	new Brizy_Admin_Blocks_Manager(Brizy_Admin_Blocks_Main::CP_GLOBAL),
	new Brizy_Editor_UrlBuilder(Brizy_Editor_Project::get(), $post),
	Brizy_Config::getCompilerUrls(),
	Brizy_Config::getCompilerDownloadUrl()
);

echo 'needsCompile=' . ($compiler->needsCompile($post) ? 'yes' : 'no') . "\n";
echo 'BRIZY_EDITOR_VERSION=' . BRIZY_EDITOR_VERSION . "\n";
echo 'post compiler=' . $post->get_compiler_version() . "\n";

$html = file_get_contents('http://127.0.0.1/distintivos/');
echo 'http brz-section=' . substr_count($html, 'brz-section') . "\n";
echo 'brizy len after http=' . strlen((string)get_post_meta($page_id, 'brizy', true)) . "\n";
