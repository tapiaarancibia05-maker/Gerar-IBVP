<?php
/**
 * Diagnóstico formulario contacto + mail — one-shot web.
 * GET ?k=TOKEN
 */
declare(strict_types=1);

const IBVP_MAIL_DIAG_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');
@set_time_limit(120);

if (($_GET['k'] ?? '') !== IBVP_MAIL_DIAG_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';

echo "=== IBVP mail diagnostic ===\n";
echo 'admin_email=' . get_option('admin_email') . "\n";
echo 'ibvp_contact_forms=' . (class_exists('IBVP_Contact_Forms') ? 'yes' : 'no') . "\n";
echo 'ibvp_smtp_mail=' . (class_exists('IBVP_SMTP_Mail') ? 'yes' : 'no') . "\n";

$secrets = ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php';
echo 'smtp_secrets_file=' . (is_readable($secrets) ? 'yes' : 'no') . "\n";

if (is_readable($secrets)) {
	require $secrets;
	echo 'smtp_user=' . (defined('IBVP_SMTP_USER') ? IBVP_SMTP_USER : '?') . "\n";
	echo 'smtp_pass_set=' . (defined('IBVP_SMTP_PASS') && IBVP_SMTP_PASS !== '' ? 'yes' : 'no') . "\n";
}

$form_id = 'bMqnwaRe8URe';
if (class_exists('Brizy_Editor_Forms_FormManager')) {
	$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
	$form = $manager->getForm($form_id);
	if ($form) {
		echo "form_found=$form_id integrations=" . count($form->getIntegrations()) . "\n";
		foreach ($form->getIntegrations() as $integration) {
			$to = method_exists($integration, 'getEmailTo') ? $integration->getEmailTo() : '?';
			echo '  integration completed=' . json_encode($integration->isCompleted()) . " emailTo=$to\n";
		}
	} else {
		echo "form_not_found=$form_id\n";
	}
}

$test_to = 'iglesiabiblicavalpo@gmail.com';
$sent = wp_mail(
	$test_to,
	'IBVP test contacto ' . gmdate('Y-m-d H:i:s'),
	"Mensaje de prueba desde diagnostico IBVP.\nSitio: " . home_url('/')
);
echo 'wp_mail_test=' . ($sent ? 'ok' : 'fail') . "\n";

global $phpmailer;
if (isset($phpmailer) && is_object($phpmailer) && !empty($phpmailer->ErrorInfo)) {
	echo 'phpmailer_error=' . $phpmailer->ErrorInfo . "\n";
}

@unlink(__FILE__);
echo "done\n";
