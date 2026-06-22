<?php
/**
 * Escribe ibvp-smtp-secrets.php en el servidor.
 * Uso: sudo -u www-data php configure-ibvp-smtp.php 'APP_PASSWORD'
 */
if ($argc < 2 || trim($argv[1]) === '') {
	fwrite(STDERR, "Uso: php configure-ibvp-smtp.php 'APP_PASSWORD'\n");
	exit(1);
}

$pass = $argv[1];
$user = $argv[2] ?? 'tapia.arancibia05@gmail.com';
$target = '/var/www/html/wp-content/mu-plugins/ibvp-smtp-secrets.php';

$content = <<<PHP
<?php
define('IBVP_SMTP_HOST', 'smtp.gmail.com');
define('IBVP_SMTP_PORT', 587);
define('IBVP_SMTP_SECURE', 'tls');
define('IBVP_SMTP_USER', '{$user}');
define('IBVP_SMTP_PASS', '{$pass}');
define('IBVP_SMTP_FROM', '{$user}');
define('IBVP_SMTP_FROM_NAME', 'IBVP Contacto');

PHP;

file_put_contents($target, $content);
chmod($target, 0600);
chown($target, 'www-data');
chgrp($target, 'www-data');

echo "ok secrets={$target} user={$user}\n";
