<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = (int) ($argv[1] ?? 5673);
$raw = $wpdb->get_var($wpdb->prepare(
	"SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = 'brizy'",
	$page_id
));
$data = maybe_unserialize($raw);
if (!is_array($data)) {
	echo "no data\n";
	exit(1);
}

function walk($node, $path, &$hits) {
	if (is_string($node)) {
		if (stripos($node, 'distintivo') !== false || stripos($node, 'lorem') !== false) {
			$hits[] = [$path, substr($node, 0, 200)];
		}
		return;
	}
	if (!is_array($node)) {
		return;
	}
	foreach ($node as $k => $v) {
		walk($v, $path . '/' . $k, $hits);
	}
}

$hits = [];
walk($data, '', $hits);
echo "hits: " . count($hits) . "\n";
foreach ($hits as [$path, $text]) {
	echo "$path => $text\n";
}

// show top keys
echo "top keys: " . implode(', ', array_keys($data)) . "\n";
if (isset($data['brizy-post'])) {
	echo "brizy-post keys: " . implode(', ', array_keys($data['brizy-post'])) . "\n";
	foreach ($data['brizy-post'] as $k => $v) {
		if (is_string($v)) {
			echo "  $k string len=" . strlen($v) . "\n";
		} elseif (is_array($v)) {
			echo "  $k array count=" . count($v) . "\n";
		}
	}
}
