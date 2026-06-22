<?php
/**
 * Prueba variantes SMTP HostGator — one-shot.
 */
declare(strict_types=1);

const IBVP_SMTP_TEST_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');

if (($_GET['k'] ?? '') !== IBVP_SMTP_TEST_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';

$secrets = ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php';
if (!is_readable($secrets)) {
	exit("no secrets\n");
}
require $secrets;

$user = IBVP_SMTP_USER;
$pass = IBVP_SMTP_PASS;
$to = defined('IBVP_CONTACT_EMAIL_TO') ? IBVP_CONTACT_EMAIL_TO : 'tapia.arancibia05@gmail.com';

$hosts = [
	['mail.iglesiabiblicadevalparaiso.org', 465, 'ssl'],
	['mail.iglesiabiblicadevalparaiso.org', 587, 'tls'],
	['iglesiabiblicadevalparaiso.org', 465, 'ssl'],
	['localhost', 25, ''],
	['127.0.0.1', 25, ''],
];

foreach ($hosts as [$host, $port, $secure]) {
	add_action('phpmailer_init', static function ($mail) use ($host, $port, $secure, $user, $pass) {
		$mail->isSMTP();
		$mail->Host = $host;
		$mail->Port = $port;
		$mail->SMTPAuth = $user !== '' && $pass !== '';
		if ($mail->SMTPAuth) {
			$mail->Username = $user;
			$mail->Password = $pass;
		}
		$mail->SMTPSecure = $secure;
		$mail->SMTPAutoTLS = $secure === 'tls';
		$mail->setFrom($user ?: 'noreply@iglesiabiblicadevalparaiso.org', 'IBVP Test');
	}, 99);

	$sent = wp_mail($to, "IBVP SMTP test $host:$port", "Prueba $host $port $secure");
	global $phpmailer;
	$err = (isset($phpmailer) && is_object($phpmailer)) ? $phpmailer->ErrorInfo : '';
	echo ($sent ? 'OK' : 'FAIL') . " $host:$port/$secure";
	if ($err) {
		echo ' — ' . substr(str_replace("\n", ' ', $err), 0, 120);
	}
	echo "\n";
	remove_all_actions('phpmailer_init', 99);
}

@unlink(__FILE__);
echo "done\n";
