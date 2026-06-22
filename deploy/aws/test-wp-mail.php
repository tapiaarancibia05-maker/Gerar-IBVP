<?php

require '/var/www/html/wp-load.php';



$to = $argv[1] ?? get_option('admin_email');

$has_smtp = is_readable(ABSPATH . 'wp-content/mu-plugins/ibvp-smtp-secrets.php');



echo 'smtp_secrets=' . ($has_smtp ? 'yes' : 'no') . "\n";



$failed = null;

add_action('wp_mail_failed', function ($error) use (&$failed) {

	$failed = $error->get_error_message();

});



$ok = wp_mail($to, 'IBVP lab wp_mail test', 'Prueba de envio SMTP desde lab IBVP.');



if ($ok) {

	echo "sent to $to\n";

} else {

	echo "fail\n";

}



if ($failed) {

	echo "error=$failed\n";

}

