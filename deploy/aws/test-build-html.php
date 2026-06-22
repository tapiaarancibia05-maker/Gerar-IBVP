<?php
require '/var/www/html/wp-load.php';
$post = Brizy_Editor_Post::get(5673);
$mgr = $post->getCompiledSectionManager();
$html = $mgr->buildHtml();
echo 'buildHtml len=' . strlen($html) . "\n";
echo 'sections in buildHtml=' . substr_count($html, 'brz-section') . "\n";
echo 'posts in buildHtml=' . substr_count($html, 'brz-posts') . "\n";
echo strip_tags(substr($html, 0, 2000)) . "\n";

$compiled = get_post_meta(5673, 'brizy-compiled-sections', true);
$json = json_decode(base64_decode($compiled, true), true);
echo 'stored blocks=' . count($json['blocks'] ?? []) . "\n";
