<?php
declare(strict_types=1);
const IBVP_SMTP_TEST_TOKEN = '__TOKEN__';
header('Content-Type: text/plain; charset=utf-8');
if (($_GET['k'] ?? '') !== IBVP_SMTP_TEST_TOKEN) {
	exit('Forbidden');
}
define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';
require ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php';
$user = IBVP_SMTP_USER;
$pass = IBVP_SMTP_PASS;
$to = IBVP_CONTACT_EMAIL_TO;
$hosts = [
	['mail.iglesiabiblicadevalparaiso.org', 587, 'tls'],
	['iglesiabiblicadevalparaiso.org', 587, 'tls'],
];
foreach ($hosts as [$host, $port, $secure]) {
	add_action('phpmailer_init', static function ($mail) use ($host, $port, $secure, $user, $pass) {
		$mail->isSMTP();
		$mail->Host = $host;
		$mail->Port = $port;
		$mail->SMTPAuth = true;
		$mail->Username = $user;
		$mail->Password = $pass;
		$mail->SMTPSecure = $secure;
		$mail->SMTPAutoTLS = true;
		$mail->SMTPOptions = [
			'ssl' => [
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true,
			],
		];
		$mail->setFrom($user, 'IBVP Test');
	}, 99);
	$sent = wp_mail($to, "IBVP SMTP $host", "Test $host:$port");
	global $phpmailer;
	$err = isset($phpmailer) ? $phpmailer->ErrorInfo : '';
	echo ($sent ? 'OK' : 'FAIL') . " $host:$port " . substr(str_replace("\n", ' ', $err), 0, 150) . "\n";
	remove_all_actions('phpmailer_init', 99);
}
@unlink(__FILE__);
