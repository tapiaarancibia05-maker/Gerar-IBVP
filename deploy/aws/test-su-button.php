<?php
require '/var/www/html/wp-load.php';

echo 'active: ' . (is_plugin_active('shortcodes-ultimate/shortcodes-ultimate.php') ? 'yes' : 'no') . PHP_EOL;

do_action('plugins_loaded');
do_action('init');

global $shortcode_tags;
$su = array_filter(array_keys($shortcode_tags), fn($t) => str_starts_with($t, 'su_'));
echo 'su shortcodes count: ' . count($su) . PHP_EOL;
echo 'su_button exists: ' . (shortcode_exists('su_button') ? 'yes' : 'no') . PHP_EOL;

if (shortcode_exists('su_button')) {
	$out = do_shortcode('[su_button url="http://example.com/test.pdf" style="flat" background="#4c82ab"]Descargar[/su_button]');
	echo substr($out, 0, 300) . PHP_EOL;
}
