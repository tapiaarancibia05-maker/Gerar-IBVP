<?php
require '/var/www/html/wp-load.php';
$page_id = 5673;

// restore
update_post_meta($page_id, 'brizy', file_get_contents('/tmp/restore-brizy-5673.ser'));
update_post_meta($page_id, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
update_post_meta($page_id, 'brizy-need-compile', '0');

$keys = [
	'brizy-compiler-version',
	'brizy-editor-version',
	'brizy-plugin-version',
	'brizy-pro-plugin-version',
	'brizy-need-compile',
	'brizy-page-data-version',
];
foreach ($keys as $k) {
	echo "$k=" . get_post_meta($page_id, $k, true) . "\n";
}
echo 'BRIZY_EDITOR_VERSION=' . BRIZY_EDITOR_VERSION . "\n";
echo 'BRIZY_VERSION=' . BRIZY_VERSION . "\n";
if (defined('BRIZY_PRO_VERSION')) echo 'BRIZY_PRO_VERSION=' . BRIZY_PRO_VERSION . "\n";

$post = Brizy_Editor_Post::get($page_id);
$compiler = new Brizy_Editor_Compiler(
	Brizy_Editor_Project::get(),
	new Brizy_Admin_Blocks_Manager(Brizy_Admin_Blocks_Main::CP_GLOBAL),
	new Brizy_Editor_UrlBuilder(Brizy_Editor_Project::get(), $post),
	Brizy_Config::getCompilerUrls(),
	Brizy_Config::getCompilerDownloadUrl()
);
echo 'needsCompile=' . ($compiler->needsCompile($post) ? 'yes' : 'no') . "\n";
