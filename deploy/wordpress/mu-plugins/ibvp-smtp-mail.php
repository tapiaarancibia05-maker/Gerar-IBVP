<?php

/**
 * Plugin Name: IBVP SMTP Mail
 * Description: Envía correo vía SMTP (Gmail 587) en EC2, donde el puerto 25 está bloqueado.
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) {
	exit;
}

final class IBVP_SMTP_Mail {

	public static function boot(): void {
		self::load_secrets();
		add_action('phpmailer_init', [self::class, 'configure_phpmailer']);
		add_action('wp_mail_failed', [self::class, 'log_failure']);
	}

	private static function load_secrets(): void {
		$secrets = ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php';
		if (is_readable($secrets)) {
			require_once $secrets;
		}
	}

	public static function configure_phpmailer($phpmailer): void {
		$config = self::config();
		if ($config === null) {
			return;
		}

		$phpmailer->isSMTP();
		$phpmailer->Host = $config['host'];
		$phpmailer->Port = $config['port'];
		$phpmailer->SMTPSecure = $config['secure'];
		$phpmailer->SMTPAuth = true;
		$phpmailer->Username = $config['user'];
		$phpmailer->Password = $config['pass'];
		$phpmailer->SMTPAutoTLS = ($config['secure'] === 'tls');
		$phpmailer->SMTPOptions = [
			'ssl' => [
				'verify_peer' => false,
				'verify_peer_name' => false,
				'allow_self_signed' => true,
			],
		];
		$phpmailer->setFrom($config['from'], $config['from_name'], false);
	}

	public static function log_failure($error): void {
		if (!is_wp_error($error)) {
			return;
		}

		error_log('IBVP wp_mail_failed: ' . $error->get_error_message());
	}

	/** @return array<string, mixed>|null */
	private static function config(): ?array {
		$secrets = ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php';
		if (is_readable($secrets)) {
			require_once $secrets;
		}

		$user = defined('IBVP_SMTP_USER') ? (string) IBVP_SMTP_USER : '';
		$pass = defined('IBVP_SMTP_PASS') ? (string) IBVP_SMTP_PASS : '';

		if ($user === '' || $pass === '') {
			return null;
		}

		return [
			'host' => defined('IBVP_SMTP_HOST') ? (string) IBVP_SMTP_HOST : 'smtp.gmail.com',
			'port' => defined('IBVP_SMTP_PORT') ? (int) IBVP_SMTP_PORT : 587,
			'secure' => defined('IBVP_SMTP_SECURE') ? (string) IBVP_SMTP_SECURE : 'tls',
			'user' => $user,
			'pass' => $pass,
			'from' => defined('IBVP_SMTP_FROM') ? (string) IBVP_SMTP_FROM : $user,
			'from_name' => defined('IBVP_SMTP_FROM_NAME') ? (string) IBVP_SMTP_FROM_NAME : 'IBVP Contacto',
		];
	}
}

IBVP_SMTP_Mail::boot();
