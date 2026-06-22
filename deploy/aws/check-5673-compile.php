<?php
require '/var/www/html/wp-load.php';
$page_id = 5673;
$post = Brizy_Editor_Post::get($page_id);
echo 'editorData=' . strlen((string) $post->getEditorData()) . "\n";
echo 'compiledHtml=' . strlen((string) $post->getCompiledHtml()) . "\n";
$compiler = new Brizy_Editor_Compiler(
	Brizy_Editor_Project::get(),
	new Brizy_Admin_Blocks_Manager(Brizy_Admin_Blocks_Main::CP_GLOBAL),
	new Brizy_Editor_UrlBuilder(Brizy_Editor_Project::get(), $post),
	Brizy_Config::getCompilerUrls(),
	Brizy_Config::getCompilerDownloadUrl()
);
echo 'needsCompile=' . ($compiler->needsCompile($post) ? 'yes' : 'no') . "\n";
echo 'need_compile_meta=' . get_post_meta($page_id, 'brizy-need-compile', true) . "\n";
