<?php
/**
 * Diagnóstico / reparación página distintivos (5673) — one-shot web.
 */
declare(strict_types=1);

const IBVP_FIX_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');
@set_time_limit(300);

if (($_GET['k'] ?? '') !== IBVP_FIX_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

$wpRoot = __DIR__;
define('WP_USE_THEMES', false);
require $wpRoot . '/wp-load.php';

$page_id = 5673;
echo "=== fix distintivos $page_id ===\n";

$keys = ['brizy', 'brizy-enabled', 'brizy-post-compiler-version', 'brizy-need-compile', '_wp_page_template'];
foreach ($keys as $key) {
	$val = get_post_meta($page_id, $key, true);
	$len = is_string($val) ? strlen($val) : (is_array($val) ? count($val) : 0);
	echo "meta $key len=$len\n";
}

if (!class_exists('Brizy_Editor_Post')) {
	exit("FAIL Brizy_Editor_Post missing\n");
}

try {
	update_post_meta($page_id, Brizy_Editor_Post::BRIZY_POST_NEEDS_COMPILE_KEY, 1);
	$post = Brizy_Editor_Post::get($page_id);
	$post->compile_page();
	$html = method_exists($post, 'getCompiledHtml') ? $post->getCompiledHtml() : '';
	echo 'compiled_html_len=' . strlen((string) $html) . "\n";
	if (strlen((string) $html) > 1000) {
		echo "compile OK (no savePost)\n";
	} else {
		echo "WARN compiled html still short\n";
	}
} catch (Throwable $e) {
	echo 'compile ERR: ' . $e->getMessage() . "\n";
}

// Test front-end render
$url = home_url('/distintivos/');
$ctx = stream_context_create(['http' => ['timeout' => 30, 'ignore_errors' => true]]);
$body = @file_get_contents($url, false, $ctx);
echo 'http_body_len=' . strlen((string) $body) . "\n";
echo 'has_brz_root=' . (strpos((string) $body, 'brz-root__container') !== false ? 'yes' : 'no') . "\n";

@unlink(__FILE__);
echo "done\n";
