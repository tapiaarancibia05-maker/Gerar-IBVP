<?php
require '/var/www/html/wp-load.php';

$page_id = (int) ($argv[1] ?? 5673);
$meta = get_post_meta($page_id, 'brizy', true);
if (!is_string($meta) || $meta === '') {
	echo "no brizy meta for $page_id\n";
	exit(1);
}

$data = json_decode($meta, true);
if (!is_array($data)) {
	echo "invalid json\n";
	exit(1);
}

$found = [];
$walker = function ($node) use (&$walker, &$found) {
	if (!is_array($node)) {
		return;
	}
	if (isset($node['items']) && is_array($node['items'])) {
		foreach ($node['items'] as $item) {
			$walker($item);
		}
	}
	if (($node['type'] ?? '') === 'RichText' || ($node['type'] ?? '') === 'Wrapper') {
		// no-op, continue into value
	}
	if (isset($node['value']) && is_array($node['value'])) {
		$walker($node['value']);
	}
	if (isset($node['items'])) {
		return;
	}
	if (isset($node['text']) && is_string($node['text']) && stripos($node['text'], 'lorem ipsum') !== false) {
		$found[] = substr($node['text'], 0, 120);
	}
};

if (isset($data['items'])) {
	foreach ($data['items'] as $item) {
		$walker($item);
	}
}

echo "matches: " . count($found) . "\n";
foreach ($found as $i => $f) {
	echo "[$i] $f\n";
}

// show page title context
$page = get_post($page_id);
echo "page: {$page->post_title} ({$page->post_name})\n";
