<?php
require '/var/www/html/wp-load.php';
global $wpdb;
$rows = $wpdb->get_results(
	"SELECT option_name, option_value FROM {$wpdb->options}
	 WHERE option_name IN ('show_on_front','page_on_front','page_for_posts','stylesheet','template')"
);
foreach ($rows as $r) {
	echo $r->option_name . '=' . $r->option_value . "\n";
}
$page_id = 9;
foreach (['brizy', 'brizy-compiled-sections'] as $key) {
	$len = strlen((string) get_post_meta($page_id, $key, true));
	echo "meta_{$key}_len={$len}\n";
}
echo 'template=' . get_page_template_slug($page_id) . "\n";
