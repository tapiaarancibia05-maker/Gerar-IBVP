<?php
require '/var/www/html/wp-load.php';

$page_id = 5673;
update_post_meta($page_id, 'brizy-need-compile', '1');

$post = Brizy_Editor_Post::get($page_id);
$post->compile_page();
$post->savePost();

$html = Brizy_Editor_Entity::get($page_id)->getCompiledHtml();
echo 'compiled_len=' . strlen($html) . ' lorem=' . (stripos($html, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
