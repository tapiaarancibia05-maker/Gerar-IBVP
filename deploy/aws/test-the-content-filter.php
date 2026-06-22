<?php
require '/var/www/html/wp-load.php';

// restore first
$page_id = 5673;
update_post_meta($page_id, 'brizy', unserialize(file_get_contents('/tmp/restore-brizy-5673.ser')));
update_post_meta($page_id, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
update_post_meta($page_id, 'brizy-need-compile', '0');
update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);

global $wp_query, $post;
$post = get_post($page_id);
setup_postdata($post);
$wp_query->is_page = true;
$wp_query->is_singular = true;
$wp_query->queried_object = $post;
$wp_query->queried_object_id = $page_id;

$content = apply_filters('the_content', get_post_field('post_content', $page_id));
echo 'filtered content len=' . strlen($content) . "\n";
echo 'sections=' . substr_count($content, 'brz-section') . "\n";
echo 'posts=' . substr_count($content, 'brz-posts') . "\n";
echo 'forms=' . substr_count($content, 'brz-forms2') . "\n";
echo strip_tags(substr($content, 0, 1500)) . "\n";
