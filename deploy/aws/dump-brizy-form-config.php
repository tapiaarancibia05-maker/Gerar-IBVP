<?php
require '/var/www/html/wp-load.php';

$source_post = (int) ($argv[1] ?? 7686);
$form_id = $argv[2] ?? 'mLdb1yRrcjF0';

$raw = get_post_meta($source_post, 'brizy-project', true);
if (!is_array($raw) || empty($raw['forms'][$form_id])) {
	echo "Form $form_id not found in project $source_post\n";
	exit(1);
}

echo json_encode($raw['forms'][$form_id], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
