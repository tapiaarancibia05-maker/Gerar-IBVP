<?php
require '/var/www/html/wp-load.php';

$page_id = 5673;
delete_post_meta($page_id, 'brizy-compiled-sections');
delete_post_meta($page_id, 'brizy-compiled-html');
update_post_meta($page_id, 'brizy-need-compile', '1');

$post = Brizy_Editor_Post::get($page_id);
$post->compile_page();
$post->savePost();

$html = Brizy_Editor_Entity::get($page_id)->getCompiledHtml();
echo 'len=' . strlen($html) . "\n";
echo 'lorem=' . (stripos($html, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
echo 'new=' . (str_contains($html, 'convicciones bíblicas') ? 'yes' : 'no') . "\n";
if (preg_match('/Distintivos de nuestra Iglesia.{0,500}/s', $html, $m)) {
	echo strip_tags($m[0]) . "\n";
}
