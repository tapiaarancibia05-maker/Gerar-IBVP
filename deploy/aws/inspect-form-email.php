<?php
require '/var/www/html/wp-load.php';

$post = Brizy_Editor_Post::get(5673);
$json = $post->getEditorData(true);
$data = json_decode($json, true);

function walk($node, $path = '') {
	if (!is_array($node)) return;
	$id = $node['value']['_id'] ?? ($node['_id'] ?? null);
	if ($id === 'bMqnwaRe8URe' || ($node['type'] ?? '') === 'Form2') {
		$val = $node['value'] ?? $node;
		if (($val['_id'] ?? '') === 'bMqnwaRe8URe') {
			echo "FORM KEYS: " . implode(', ', array_keys($val)) . "\n\n";
			foreach ($val as $k => $v) {
				if (is_scalar($v)) {
					echo "$k = $v\n";
				} elseif (is_array($v) && in_array($k, ['messages', 'integrations', 'emailTo', 'emailTemplate', 'accounts', 'fields'], true)) {
					echo "$k = " . json_encode($v, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
				}
			}
		}
	}
	foreach ($node as $k => $v) {
		if (is_array($v)) walk($v, $path . '/' . $k);
	}
}
walk($data);

// Check Brizy form accounts in DB
global $wpdb;
$tables = $wpdb->get_results("SHOW TABLES LIKE '%brizy%form%'");
echo "\nDB tables:\n";
foreach ($tables as $t) print_r($t);

$meta = $wpdb->get_results("SELECT meta_key, meta_value FROM {$wpdb->postmeta} WHERE post_id=5673 AND meta_key LIKE '%form%' LIMIT 20");
echo "\npostmeta form keys:\n";
foreach ($meta as $m) {
	echo $m->meta_key . ' len=' . strlen($m->meta_value) . "\n";
}

// Project-level form settings
$project = Brizy_Editor_Project::get();
echo "\nproject class=" . get_class($project) . "\n";

// Search all postmeta for form id
$rows = $wpdb->get_results($wpdb->prepare(
	"SELECT post_id, meta_key, LEFT(meta_value, 200) AS snippet FROM {$wpdb->postmeta} WHERE meta_value LIKE %s LIMIT 10",
	'%bMqnwaRe8URe%'
));
echo "\nmeta rows with form id:\n";
foreach ($rows as $r) {
	echo "post {$r->post_id} {$r->meta_key}: {$r->snippet}\n";
}
