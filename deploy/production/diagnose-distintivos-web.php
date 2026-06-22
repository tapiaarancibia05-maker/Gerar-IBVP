<?php
declare(strict_types=1);

const IBVP_DIAG_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');
@set_time_limit(300);

if (($_GET['k'] ?? '') !== IBVP_DIAG_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';

$page_id = 5673;
$post_obj = get_post($page_id);
echo "post status={$post_obj->post_status} template=" . get_page_template_slug($page_id) . "\n";
echo 'BRIZY_VERSION=' . (defined('BRIZY_VERSION') ? BRIZY_VERSION : '?') . "\n";
echo 'BRIZY_EDITOR_VERSION=' . (defined('BRIZY_EDITOR_VERSION') ? BRIZY_EDITOR_VERSION : '?') . "\n";
echo 'BRIZY_PRO_VERSION=' . (defined('BRIZY_PRO_VERSION') ? BRIZY_PRO_VERSION : '?') . "\n";

foreach (['brizy', 'brizy-compiled-sections', 'brizy-compiled-html', 'brizy-need-compile', 'brizy_enabled'] as $key) {
	$val = get_post_meta($page_id, $key, true);
	$len = is_string($val) ? strlen($val) : (is_array($val) ? count($val) : 0);
	echo "meta $key len=$len type=" . gettype($val) . "\n";
}

if (class_exists('Brizy_Editor_Post')) {
	$be = Brizy_Editor_Post::get($page_id);
	echo 'editorData len=' . strlen((string) $be->getEditorData()) . "\n";
	try {
		if (method_exists($be, 'getCompiledHtml')) {
			$html = (string) $be->getCompiledHtml();
			echo 'getCompiledHtml len=' . strlen($html) . " items=" . substr_count($html, 'brz-posts__item') . "\n";
		}
	} catch (Throwable $e) {
		echo 'getCompiledHtml err=' . $e->getMessage() . "\n";
	}
	if (class_exists('Brizy_Editor_Compiler')) {
		try {
			$compiler = new Brizy_Editor_Compiler(
				Brizy_Editor_Project::get(),
				new Brizy_Admin_Blocks_Manager(Brizy_Admin_Blocks_Main::CP_GLOBAL),
				new Brizy_Editor_UrlBuilder(Brizy_Editor_Project::get(), $be),
				Brizy_Config::getCompilerUrls(),
				Brizy_Config::getCompilerDownloadUrl()
			);
			echo 'compiler needsCompile=' . ($compiler->needsCompile($be) ? 'yes' : 'no') . "\n";
		} catch (Throwable $e) {
			echo 'compiler err=' . $e->getMessage() . "\n";
		}
	}
}

$content = apply_filters('the_content', $post_obj->post_content);
echo 'the_content len=' . strlen($content) . " brz-root=" . (strpos($content, 'brz-root') !== false ? 'yes' : 'no') . "\n";

$brizy = apply_filters('brizy_content', $post_obj->post_content, $post_obj);
echo 'brizy_content len=' . strlen((string) $brizy) . " items=" . substr_count((string) $brizy, 'brz-posts__item') . "\n";

@unlink(__FILE__);
echo "done\n";
