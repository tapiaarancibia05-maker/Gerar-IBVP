<?php
require '/var/www/html/wp-load.php';
$pc = get_post(5673)->post_content;
echo 'post_content len=' . strlen($pc) . "\n";
echo 'sections=' . substr_count($pc, 'brz-section') . "\n";
echo 'posts=' . substr_count($pc, 'brz-posts') . "\n";
echo strip_tags(substr($pc, 0, 1500)) . "\n";
