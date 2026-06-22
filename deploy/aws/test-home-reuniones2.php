<?php
require '/var/www/html/wp-load.php';

// Simulate front page request
global $wp_query, $post;
$wp_query->is_home = true;
$wp_query->is_front_page = true;
$wp_query->is_page = true;
$wp_query->is_singular = true;

$front_id = (int) get_option('page_on_front');
$post = get_post($front_id);
$wp_query->queried_object = $post;
$wp_query->queried_object_id = $front_id;

setup_postdata($post);
echo 'is_front_page=' . (is_front_page() ? 'yes' : 'no') . "\n";
$filtered = apply_filters('the_content', $post->post_content);
echo 'len=' . strlen($filtered) . "\n";
echo 'estudio=' . substr_count($filtered, 'Estudio') . "\n";
echo 'ibvp=' . substr_count($filtered, 'ibvpEstudio') . "\n";
