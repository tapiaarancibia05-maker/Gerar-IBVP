<?php
require '/var/www/html/wp-load.php';
$page_id = 5673;
update_post_meta($page_id, 'brizy', unserialize(file_get_contents('/tmp/restore-brizy-5673.ser')));
update_post_meta($page_id, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
update_post_meta($page_id, 'brizy-need-compile', '0');
update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);

$post = Brizy_Editor_Post::get($page_id);
$project = Brizy_Editor_Project::get();
$raw = $post->getCompiledHtml();
echo 'raw compiled len=' . strlen($raw) . ' sections=' . substr_count($raw, 'brz-section') . ' posts=' . substr_count($raw, 'brz-posts') . "\n";

$filtered = apply_filters('brizy_content', $raw, $project, $post->getWpPost(), 'body');
echo 'brizy_content len=' . strlen($filtered) . ' sections=' . substr_count($filtered, 'brz-section') . ' posts=' . substr_count($filtered, 'brz-posts') . "\n";

// also test the_content pipeline end state via HTTP is different - test fix_distintivos
$after = apply_filters('the_content', $filtered);
echo 'the_content len=' . strlen($after) . ' sections=' . substr_count($after, 'brz-section') . ' posts=' . substr_count($after, 'brz-posts') . "\n";
