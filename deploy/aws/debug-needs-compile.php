<?php
require '/var/www/html/wp-load.php';
update_post_meta(5673, 'brizy', file_get_contents('/tmp/restore-brizy-5673.ser'));
update_post_meta(5673, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
$post = Brizy_Editor_Post::get(5673);
echo 'compiler_version=' . $post->get_compiler_version() . "\n";
echo 'BRIZY_MINIMUM_COMPILER_VERSION=' . BRIZY_MINIMUM_COMPILER_VERSION . "\n";
echo 'compiled sections empty=' . (empty($post->getCompiledSections()) ? 'yes' : 'no') . "\n";
echo 'compiled len=' . strlen($post->getCompiledSections()) . "\n";

$currentCompiler = preg_replace("/((-beta\d+?)?-wp)$/", "", $post->get_compiler_version());
$v2 = preg_replace("/((-beta\d+?)?-wp)$/", "", BRIZY_MINIMUM_COMPILER_VERSION);
echo "compare $currentCompiler vs $v2 = " . version_compare($currentCompiler, $v2, "<") . "\n";

$compiler = new Brizy_Editor_Compiler(
	Brizy_Editor_Project::get(),
	new Brizy_Admin_Blocks_Manager(Brizy_Admin_Blocks_Main::CP_GLOBAL),
	new Brizy_Editor_UrlBuilder(Brizy_Editor_Project::get(), $post),
	Brizy_Config::getCompilerUrls(),
	Brizy_Config::getCompilerDownloadUrl()
);
echo 'needsCompile=' . ($compiler->needsCompile($post) ? 'yes' : 'no') . "\n";
