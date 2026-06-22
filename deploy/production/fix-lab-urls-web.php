<?php
/**
 * Reemplaza URLs lab/viejas por dominio producción (respeta meta serializada).
 */
declare(strict_types=1);

const IBVP_URLFIX_TOKEN = '__TOKEN__';

header('Content-Type: text/plain; charset=utf-8');
@set_time_limit(300);

if (($_GET['k'] ?? '') !== IBVP_URLFIX_TOKEN) {
	http_response_code(403);
	exit('Forbidden');
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';
global $wpdb;

define('IBVP_ALLOW_BRIZY_META_SAVE', true);

$prod = 'https://iglesiabiblicadevalparaiso.org';
$from = [
	'http://98.93.93.128',
	'https://98.93.93.128',
	'http://3.236.144.229',
	'https://3.236.144.229',
	'http://iglesiabiblicadevalparaiso.org',
];
$total = 0;

function ibvp_replace_urls(mixed $value) {
	global $from, $prod, $total;
	if (is_string($value)) {
		$new = $value;
		foreach ($from as $old) {
			$new = str_replace($old, $prod, $new);
		}
		if ($new !== $value) {
			$total++;
		}
		return $new;
	}
	if (is_array($value)) {
		foreach ($value as $k => $v) {
			$value[$k] = ibvp_replace_urls($v);
		}
		return $value;
	}
	return $value;
}

function ibvp_fix_scalar(string $raw): string {
	global $from, $prod, $total;
	if ($raw === '' || str_contains($raw, 'http') === false) {
		return $raw;
	}
	$maybe = @unserialize($raw);
	if ($maybe !== false || $raw === 'b:0;') {
		$fixed = ibvp_replace_urls($maybe);
		if ($fixed !== $maybe) {
			return serialize($fixed);
		}
		return $raw;
	}
	$new = $raw;
	foreach ($from as $old) {
		$new = str_replace($old, $prod, $new);
	}
	if ($new !== $raw) {
		$total++;
	}
	return $new;
}

$posts = $wpdb->get_results(
	"SELECT ID, post_content, guid FROM {$wpdb->posts}
	 WHERE post_content LIKE '%98.93.93.128%' OR post_content LIKE '%3.236.144.229%'
	    OR guid LIKE '%98.93.93.128%' OR guid LIKE '%3.236.144.229%'
	 LIMIT 300"
);
foreach ($posts as $p) {
	$wpdb->update(
		$wpdb->posts,
		[
			'post_content' => ibvp_fix_scalar((string) $p->post_content),
			'guid' => ibvp_fix_scalar((string) $p->guid),
		],
		['ID' => $p->ID]
	);
}

$metas = $wpdb->get_results(
	"SELECT meta_id, meta_value FROM {$wpdb->postmeta}
	 WHERE meta_value LIKE '%98.93.93.128%' OR meta_value LIKE '%3.236.144.229%'
	 LIMIT 500"
);
foreach ($metas as $m) {
	$fixed = ibvp_fix_scalar((string) $m->meta_value);
	if ($fixed !== $m->meta_value) {
		$wpdb->update($wpdb->postmeta, ['meta_value' => $fixed], ['meta_id' => $m->meta_id]);
	}
}

$opts = $wpdb->get_results(
	"SELECT option_id, option_value FROM {$wpdb->options}
	 WHERE option_value LIKE '%98.93.93.128%' OR option_value LIKE '%3.236.144.229%'
	 LIMIT 100"
);
foreach ($opts as $o) {
	$fixed = ibvp_fix_scalar((string) $o->option_value);
	if ($fixed !== $o->option_value) {
		$wpdb->update($wpdb->options, ['option_value' => $fixed], ['option_id' => $o->option_id]);
	}
}

echo "replacements=$total\n";
@unlink(__FILE__);
echo "done\n";
