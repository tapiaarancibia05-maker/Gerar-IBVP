<?php
require '/var/www/html/wp-load.php';
global $wpdb;

$page_id = 5673;
foreach (['brizy', 'brizy-compiled-sections'] as $key) {
	$len = $wpdb->get_var($wpdb->prepare(
		"SELECT LENGTH(meta_value) FROM {$wpdb->postmeta} WHERE post_id=%d AND meta_key=%s",
		$page_id,
		$key
	));
	echo "$key len=$len\n";
}

$compiled = $wpdb->get_var("SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id=5673 AND meta_key='brizy-compiled-sections'");
$decoded = base64_decode($compiled, true);
echo 'compiled decode ok: ' . ($decoded !== false ? 'yes len=' . strlen($decoded) : 'no') . "\n";
json_decode($decoded);
echo 'json error: ' . json_last_error_msg() . "\n";

$post = Brizy_Editor_Post::get($page_id);
try {
	$mgr = $post->getCompiledSectionManager();
	$built = $mgr->buildHtml();
	echo 'buildHtml len=' . strlen($built) . "\n";
} catch (Throwable $e) {
	echo 'buildHtml error: ' . $e->getMessage() . "\n";
}
