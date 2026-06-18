<?php
require '/var/www/html/wp-load.php';

$result = activate_plugin('shortcodes-ultimate/shortcodes-ultimate.php');
if (is_wp_error($result)) {
	echo 'activate error: ' . $result->get_error_message() . PHP_EOL;
}

echo 'active: ' . (is_plugin_active('shortcodes-ultimate/shortcodes-ultimate.php') ? 'yes' : 'no') . PHP_EOL;
echo 'su_button: ' . (shortcode_exists('su_button') ? 'yes' : 'no') . PHP_EOL;

$sample = do_shortcode('[su_button url="' . esc_url(home_url('/wp-content/uploads/2021/01/Divorcio-y-Nuevo-Matrimonio.pdf')) . '" style="flat" background="#4c82ab" icon="icon: file-pdf-o"]Descargar[/su_button]');
echo 'sample has button class: ' . (strpos($sample, 'su-button') !== false ? 'yes' : 'no') . PHP_EOL;
