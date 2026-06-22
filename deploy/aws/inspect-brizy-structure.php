<?php
require '/var/www/html/wp-load.php';
$data = get_post_meta(4068, 'brizy', true);
if (!is_array($data)) { echo "no data\n"; exit; }
$post = $data['brizy-post'] ?? [];
foreach ($post as $k => $v) {
	if (is_string($v)) {
		echo "$k strlen=" . strlen($v) . "\n";
	} else {
		echo "$k type=" . gettype($v) . "\n";
	}
}
