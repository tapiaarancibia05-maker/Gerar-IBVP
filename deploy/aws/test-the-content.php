<?php
require '/var/www/html/wp-load.php';

global $wp_query, $post;
$wp_query = new WP_Query(['page_id' => 5673]);
$wp_query->the_post();
$content = apply_filters('the_content', get_the_content());
echo 'filtered content len=' . strlen($content) . "\n";
echo 'brz-section count=' . substr_count($content, 'brz-section') . "\n";
echo 'lorem=' . (stripos($content, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
wp_reset_postdata();
