<?php
/**
 * Orquestador web one-shot — HostGator sin SSH.
 * Se elimina tras ejecutarse con éxito.
 */
declare(strict_types=1);

const IBVP_DEPLOY_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');
@set_time_limit(600);
@ini_set('memory_limit', '512M');

if (($_GET['k'] ?? '') !== IBVP_DEPLOY_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

$wpRoot = __DIR__;
$log = static function (string $msg): void {
	echo $msg, "\n";
	@flush();
};

$log('=== IBVP web deploy v1.4 ===');
$log('WP_ROOT=' . $wpRoot);

$steps = [
	'patch' => $wpRoot . '/patch-brizy-ibvp-web.php',
	'forms' => $wpRoot . '/configure-ibvp-contact-forms.php',
	'shortcodes' => $wpRoot . '/activate-shortcodes.php',
	'pdfs' => $wpRoot . '/fix-pdf-symlinks.php',
	'verify' => $wpRoot . '/post-deploy-verify-web.php',
];

foreach ($steps as $name => $path) {
	if (!is_file($path)) {
		$log("FAIL missing $name: $path");
		http_response_code(500);
		exit(1);
	}
	$log("\n--- step: $name ---");
	ob_start();
	try {
		include $path;
	} catch (Throwable $e) {
		ob_end_clean();
		$log('FAIL ' . $name . ': ' . $e->getMessage());
		http_response_code(500);
		exit(1);
	}
	$out = ob_get_clean();
	echo $out;
	if (!str_ends_with($out, "\n")) {
		echo "\n";
	}
}

$cleanup = [
	'ibvp-web-orchestrator.php',
	'patch-brizy-ibvp-web.php',
	'patch-brizy-ibvp.php',
	'configure-ibvp-contact-forms.php',
	'activate-shortcodes.php',
	'fix-pdf-symlinks.php',
	'fix-pdf-symlinks.sh',
	'post-deploy-verify.php',
	'post-deploy-verify-web.php',
	'run-production-deploy.sh',
	'brizy-regen.php',
];

$log("\n--- cleanup ---");
foreach ($cleanup as $file) {
	$full = $wpRoot . '/' . $file;
	if (is_file($full) && @unlink($full)) {
		$log("removed $file");
	}
}

$log("\nOK: deploy web completado.");
$log('Verifica: https://iglesiabiblicadevalparaiso.org/distintivos/');
