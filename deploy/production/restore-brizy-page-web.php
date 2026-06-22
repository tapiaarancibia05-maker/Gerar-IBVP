<?php
/**
 * Restaura postmeta Brizy desde export lab JSON — one-shot web.
 * GET ?k=TOKEN&page=PAGE_ID
 */
declare(strict_types=1);

const IBVP_RESTORE_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');
@set_time_limit(300);

if (($_GET['k'] ?? '') !== IBVP_RESTORE_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

$page_id = (int) ($_GET['page'] ?? 0);
if ($page_id <= 0) {
	exit("FAIL missing page id\n");
}

$wpRoot = __DIR__;
define('WP_USE_THEMES', false);
require $wpRoot . '/wp-load.php';
define('IBVP_ALLOW_BRIZY_META_SAVE', true);

$jsonPath = __DIR__ . "/brizy-{$page_id}-lab-export.json";
if (!is_file($jsonPath)) {
	exit("FAIL missing export json for page $page_id\n");
}

$payload = json_decode(file_get_contents($jsonPath), true);
if (!is_array($payload) || empty($payload['meta']) || !is_array($payload['meta'])) {
	exit("FAIL invalid export JSON\n");
}

echo "=== restore brizy page $page_id from lab ===\n";

foreach ($payload['meta'] as $key => $b64) {
	if (!is_string($key) || !is_string($b64) || $b64 === '') {
		continue;
	}
	$raw = base64_decode($b64, true);
	if ($raw === false) {
		echo "SKIP bad b64 key=$key\n";
		continue;
	}
	if ($key === 'brizy') {
		$storage = @unserialize($raw);
		if (is_array($storage)) {
			update_post_meta($page_id, $key, $storage);
			echo "meta $key array keys=" . count($storage) . "\n";
			continue;
		}
	}
	update_post_meta($page_id, $key, $raw);
	echo "meta $key len=" . strlen($raw) . "\n";
}

update_post_meta($page_id, 'brizy-need-compile', '0');
update_post_meta($page_id, 'brizy_enabled', '1');
update_post_meta($page_id, '_wp_page_template', 'brizy-blank-template.php');
if (defined('BRIZY_EDITOR_VERSION')) {
	update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);
	update_post_meta($page_id, 'brizy-post-editor-version', BRIZY_EDITOR_VERSION);
}
if (defined('BRIZY_VERSION')) {
	update_post_meta($page_id, 'brizy-post-plugin-version', BRIZY_VERSION);
}
if (defined('BRIZY_PRO_VERSION')) {
	update_post_meta($page_id, 'brizy-post-pro-plugin-version', BRIZY_PRO_VERSION);
}

$html_len = 0;
$posts_items = 0;
if (class_exists('Brizy_Editor_Post')) {
	try {
		$post = Brizy_Editor_Post::get($page_id);
		echo 'editorData len=' . strlen((string) $post->getEditorData()) . "\n";
		if (method_exists($post, 'getCompiledHtml')) {
			$html = (string) $post->getCompiledHtml();
			$html_len = strlen($html);
			$posts_items = substr_count($html, 'brz-posts__item');
			echo 'getCompiledHtml_len=' . $html_len . "\n";
			echo 'compiled_posts_items=' . $posts_items . "\n";
		}
		if (class_exists('Brizy_Editor_Compiler')) {
			$compiler = new Brizy_Editor_Compiler(
				Brizy_Editor_Project::get(),
				new Brizy_Admin_Blocks_Manager(Brizy_Admin_Blocks_Main::CP_GLOBAL),
				new Brizy_Editor_UrlBuilder(Brizy_Editor_Project::get(), $post),
				Brizy_Config::getCompilerUrls(),
				Brizy_Config::getCompilerDownloadUrl()
			);
			echo 'compiler needsCompile=' . ($compiler->needsCompile($post) ? 'yes' : 'no') . "\n";
		}
	} catch (Throwable $e) {
		echo 'brizy err=' . $e->getMessage() . "\n";
	}
}

@unlink($jsonPath);
@unlink(__FILE__);
echo "done page=$page_id\n";
