<?php
require '/var/www/html/wp-load.php';
global $wpdb;
$raw = $wpdb->get_var("SELECT meta_value FROM wp_postmeta WHERE post_id=4068 AND meta_key='brizy'");
$data = maybe_unserialize($raw);
$j = base64_decode($data['brizy-post']['editor_data'], true);
echo 'json_count=' . substr_count($j, 'Vivimos en Chile durante un año') . "\n";
