<?php
require '/var/www/html/wp-load.php';

$page_id = (int) ($argv[1] ?? 5673);
$entity = Brizy_Editor_Entity::get($page_id);
$html = $entity->getCompiledHtml();

// Dump structure around title
if (preg_match('/Distintivos de nuestra Iglesia.{0,1200}/s', $html, $m)) {
	file_put_contents('/tmp/distintivos-snippet.html', $m[0]);
	echo "snippet saved len=" . strlen($m[0]) . "\n";
	echo strip_tags($m[0]) . "\n";
}

// Check if brizy uses storage
$post = Brizy_Editor_Post::get($page_id);
$ref = new ReflectionClass($post);
echo "class: " . get_class($post) . "\n";
