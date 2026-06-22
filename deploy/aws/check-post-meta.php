<?php
require '/var/www/html/wp-load.php';
$id = 5065;
echo 'brizy_enabled=' . get_post_meta($id, 'brizy_enabled', true) . PHP_EOL;
echo 'brizy_post_uid=' . get_post_meta($id, 'brizy_post_uid', true) . PHP_EOL;
if (class_exists('Brizy_Editor_Entity')) {
	echo 'isBrizyEnabled=' . (Brizy_Editor_Entity::isBrizyEnabled($id) ? '1' : '0') . PHP_EOL;
}
