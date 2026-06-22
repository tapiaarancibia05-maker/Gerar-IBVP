<?php
require '/var/www/html/wp-load.php';
$post = Brizy_Editor_Post::get(5673);
echo 'compiler_version=' . $post->get_compiler_version() . "\n";
echo 'needs_compile meta=' . get_post_meta(5673, 'brizy-need-compile', true) . "\n";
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
echo 'after http brizy len=' . strlen((string)get_post_meta(5673, 'brizy', true)) . "\n";
echo 'body section tags=' . preg_match_all('/<section[^>]+class="[^"]*brz-section/', $body) . "\n";
echo 'body posts items=' . substr_count($body, 'brz-posts__item') . "\n";
echo 'page size=' . strlen($html) . "\n";
