<?php
require '/var/www/html/wp-load.php';

foreach ([5673 => 'distintivos', 2105 => 'quienes-somos'] as $id => $slug) {
	$p = get_post($id);
	echo "=== $slug ($id) ===\n";
	echo 'post_content len=' . strlen($p->post_content) . "\n";
	echo 'has brz-root__container in post_content: ' . (strpos($p->post_content, 'brz-root__container') !== false ? 'yes' : 'no') . "\n";
	echo 'template: ' . get_post_meta($id, '_wp_page_template', true) . "\n";
	echo 'brizy_enabled: ' . get_post_meta($id, 'brizy_enabled', true) . "\n";
}
