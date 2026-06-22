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

$post = Brizy_Editor_Post::get($page_id);
echo 'compiler=' . $post->get_compiler_version() . "\n";
echo 'editor len=' . strlen((string)$post->getEditorData()) . "\n";

$compiler = new Brizy_Editor_Compiler(
	Brizy_Editor_Project::get(),
	new Brizy_Admin_Blocks_Manager(Brizy_Admin_Blocks_Main::CP_GLOBAL),
	new Brizy_Editor_UrlBuilder(Brizy_Editor_Project::get(), $post),
	Brizy_Config::getCompilerUrls(),
	Brizy_Config::getCompilerDownloadUrl()
);
echo 'needsCompile=' . ($compiler->needsCompile($post) ? 'yes' : 'no') . "\n";

$html = file_get_contents('http://127.0.0.1/distintivos/');
$body = substr($html, strpos($html, '<body'));
echo 'page size=' . strlen($html) . "\n";
echo 'sections=' . preg_match_all('/<section[^>]+class="[^"]*brz-section/', $body) . "\n";
echo 'posts=' . substr_count($body, 'brz-posts__item') . "\n";

$brizy_after = get_post_meta($page_id, 'brizy', true);
echo 'brizy after is_array=' . (is_array($brizy_after) ? 'yes' : 'no') . "\n";
if (is_array($brizy_after) && isset($brizy_after['brizy-post']['editor_data'])) {
	echo 'editor after len=' . strlen($brizy_after['brizy-post']['editor_data']) . "\n";
}

if (preg_match_all('/href="([^"]*como-evangelizar[^"]*)"/', $body, $m)) {
	echo 'como-evangelizar links=' . count($m[1]) . "\n";
}
