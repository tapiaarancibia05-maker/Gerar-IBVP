<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
$json = json_encode($data, JSON_UNESCAPED_UNICODE);

$needles = ['lorem', 'adipisicing', 'Distintivos de nuestra', 'dolore magna'];
foreach ($needles as $n) {
	echo "$n: " . substr_count(strtolower($json), strtolower($n)) . "\n";
}

$pos = stripos($json, 'Distintivos de nuestra');
if ($pos !== false) {
	echo substr($json, $pos, 500) . "\n";
}

// template?
$tpl = get_post_meta($page_id, '_wp_page_template', true);
echo "template: $tpl\n";

// search all postmeta for lorem on this page
$rows = $wpdb->get_results($wpdb->prepare(
	"SELECT meta_key, LENGTH(meta_value) len FROM {$wpdb->postmeta}
	 WHERE post_id = %d AND meta_value LIKE %s",
	$page_id,
	'%lorem%'
));
foreach ($rows as $r) {
	echo "meta with lorem: {$r->meta_key} len={$r->len}\n";
}

// Brizy templates assigned?
if (class_exists('Brizy_Admin_Templates')) {
	echo "templates class exists\n";
}
