<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);
$rows = $wpdb->get_results($wpdb->prepare(
	"SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d",
	$page_id
));

foreach ($rows as $row) {
	$val = (string) $row->meta_value;
	if (stripos($val, 'Distintivos de nuestra') !== false) {
		echo "DISTINTIVOS in {$row->meta_key}\n";
	}
	if (stripos($val, 'lorem ipsum') !== false) {
		echo "LOREM in {$row->meta_key}\n";
		$pos = stripos($val, 'lorem ipsum');
		echo substr($val, max(0, $pos - 60), 250) . "\n";
	}
}

// Search all pages for this lorem block
$all = $wpdb->get_results(
	"SELECT post_id, meta_key FROM {$wpdb->postmeta}
	 WHERE meta_value LIKE '%Lorem ipsum dolor sit amet, consectetur adipisicing%'
	 LIMIT 20"
);
echo "global matches: " . count($all) . "\n";
foreach ($all as $r) {
	$p = get_post($r->post_id);
	$slug = $p ? $p->post_name : '?';
	echo "  {$r->post_id} {$slug} {$r->meta_key}\n";
}
