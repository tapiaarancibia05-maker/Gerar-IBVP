<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$rows = $wpdb->get_results("SELECT option_name, LENGTH(option_value) len FROM {$wpdb->options} WHERE option_value LIKE '%bMqnwaRe8URe%' OR option_value LIKE '%emailTo%' LIMIT 20");
echo "options with form/email:\n";
foreach ($rows as $r) echo "  {$r->option_name} len={$r->len}\n";

$project_id = $wpdb->get_var("SELECT ID FROM {$wpdb->posts} WHERE post_type='brizy-project' LIMIT 1");
echo "\nbrizy-project post_id=$project_id\n";

if ($project_id) {
	$meta = $wpdb->get_results($wpdb->prepare(
		"SELECT meta_key, LENGTH(meta_value) len FROM {$wpdb->postmeta} WHERE post_id=%d",
		$project_id
	));
	foreach ($meta as $m) echo "  {$m->meta_key} len={$m->len}\n";

	$forms = get_post_meta($project_id, 'brizy', true);
	if (is_array($forms)) {
		echo "\nbrizy project keys: " . implode(', ', array_keys($forms)) . "\n";
	}
}

// search postmeta for forms json
$pm = $wpdb->get_results("SELECT post_id, meta_key, LEFT(meta_value,120) snip FROM {$wpdb->postmeta} WHERE meta_value LIKE '%emailTo%' LIMIT 10");
echo "\npostmeta emailTo:\n";
foreach ($pm as $p) echo "  post {$p->post_id} {$p->meta_key}: {$p->snip}\n";

// HTML form action
$html = file_get_contents('http://127.0.0.1/distintivos/');
if (preg_match('/<form[^>]*data-brz-form-id="bMqnwaRe8URe"[^>]*>/', $html, $m)) {
	echo "\nform tag: " . $m[0] . "\n";
}
