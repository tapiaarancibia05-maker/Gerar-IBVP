<?php
/** Web-safe verify (sin exit code fatal al orquestador). */
define('IBVP_WEB_DEPLOY', true);

$wpRoot = __DIR__;
require $wpRoot . '/wp-load.php';

$base = rtrim(home_url(), '/');
$paths = [
	'/' => 'home',
	'/quienes-somos/' => 'quienes-somos',
	'/distintivos/' => 'distintivos',
	'/articulos/' => 'articulos',
	'/sermones/' => 'sermones',
];

$mu_plugins = [
	'ibvp-site-header.php',
	'ibvp-brizy-downloads.php',
	'ibvp-contact-forms.php',
	'ibvp-youtube-sermons.php',
	'ibvp-latest-articles.php',
];

echo "=== IBVP post-deploy verify v1.4 ===\n";
echo "site: $base\n\n";

$fail = 0;

foreach ($mu_plugins as $file) {
	$path = WP_CONTENT_DIR . '/mu-plugins/' . $file;
	$ok = is_file($path);
	echo ($ok ? 'PASS' : 'FAIL') . " mu-plugin $file\n";
	if (!$ok) {
		$fail++;
	}
}

$ui_css = WP_CONTENT_DIR . '/mu-plugins/ibvp-site-header/ibvp-brizy-ui.css';
echo (is_file($ui_css) ? 'PASS' : 'FAIL') . " ibvp-brizy-ui.css\n";
if (!is_file($ui_css)) {
	$fail++;
}

foreach ($paths as $path => $label) {
	$url = $base . $path;
	$ctx = stream_context_create(['http' => ['timeout' => 30, 'ignore_errors' => true]]);
	$body = @file_get_contents($url, false, $ctx);
	$code = 0;
	if (isset($http_response_header[0]) && preg_match('/\d{3}/', $http_response_header[0], $m)) {
		$code = (int) $m[0];
	}
	$ok = $code === 200 && is_string($body) && $body !== '';
	echo ($ok ? 'PASS' : 'FAIL') . " HTTP $code $label\n";
	if (!$ok) {
		$fail++;
		continue;
	}
	if ($label === 'quienes-somos' && strpos($body, '{{brizy_dc_post_loop') !== false) {
		echo "FAIL tags crudos en quienes-somos\n";
		$fail++;
	}
}

if (shortcode_exists('su_button')) {
	echo "PASS shortcode su_button\n";
} else {
	echo "FAIL shortcode su_button\n";
	$fail++;
}

echo "\n" . ($fail === 0 ? "RESULT: OK\n" : "RESULT: $fail failure(s)\n");
