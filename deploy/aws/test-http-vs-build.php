<?php
require '/var/www/html/wp-load.php';
$page_id = 5673;
update_post_meta($page_id, 'brizy', unserialize(file_get_contents('/tmp/restore-brizy-5673.ser')));
update_post_meta($page_id, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
update_post_meta($page_id, 'brizy-need-compile', '0');
update_post_meta($page_id, 'brizy-post-compiler-version', BRIZY_EDITOR_VERSION);
update_post_meta($page_id, 'brizy-post-editor-version', BRIZY_EDITOR_VERSION);
update_post_meta($page_id, 'brizy-post-plugin-version', BRIZY_VERSION);

$html = file_get_contents('http://127.0.0.1/distintivos/');
$body = substr($html, strpos($html, '<body'));

$post = Brizy_Editor_Post::get($page_id);
$build = $post->getCompiledSectionManager()->buildHtml();

echo "HTTP body sections=" . substr_count($body, '<section') . " posts=" . substr_count($body, 'brz-posts__item') . " len=" . strlen($body) . "\n";
echo "After HTTP buildHtml sections=" . substr_count($build, 'brz-section') . " len=" . strlen($build) . "\n";
echo "brizy is_array=" . (is_array(get_post_meta($page_id, 'brizy', true)) ? 'yes' : 'no') . "\n";
echo "compiled meta len=" . strlen((string)get_post_meta($page_id, 'brizy-compiled-sections', true)) . "\n";

// count blocks in compiled json
$c = get_post_meta($page_id, 'brizy-compiled-sections', true);
$j = json_decode(base64_decode($c, true), true);
echo 'blocks in meta=' . count($j['blocks'] ?? []) . "\n";
