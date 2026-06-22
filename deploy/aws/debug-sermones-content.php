<?php
require '/var/www/html/wp-load.php';
$_SERVER['REQUEST_URI'] = '/sermones/';
$post = get_page_by_path('sermones');
setup_postdata($post);
global $wp_query;
$wp_query = new WP_Query(['page_id' => $post->ID]);
$wp_query->is_page = true;
$wp_query->is_singular = true;
$raw = apply_filters('the_content', $post->post_content);
echo 'raw post_content len=' . strlen($post->post_content) . "\n";
echo 'after the_content len=' . strlen($raw) . "\n";
echo 'brz-posts__item count=' . substr_count($raw, 'class="brz-posts__item"') . "\n";
echo 'lorem=' . (stripos($raw, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";

// without our filters - get brizy compiled
remove_all_filters('the_content');
remove_all_filters('brizy_content');
