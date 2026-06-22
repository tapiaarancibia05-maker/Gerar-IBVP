<?php
require '/var/www/html/wp-load.php';
$url = 'http://127.0.0.1/como-evangelizar-a-los-hijos/';
$html = file_get_contents($url);

$post = get_page_by_path('como-evangelizar-a-los-hijos', OBJECT, 'post');
echo 'post_id=' . ($post->ID ?? 0) . "\n";

$filters = ['the_content', 'brizy_content', 'brizy_template_content_compiled'];
foreach ($filters as $f) {
    echo $f . ' has sermon inject: ' . (has_filter($f, ['IBVP_YouTube_Sermons', 'inject_sermons']) ? 'yes' : 'no') . "\n";
}

// Simulate inject
$ref = new ReflectionMethod('IBVP_YouTube_Sermons', 'inject_sermons');
$ref->setAccessible(true);

// get template content via the_content simulation - use raw curl html is already processed

$pos = strpos($html, 'd3d1BbGPBbzB');
echo 'heading id pos=' . $pos . "\n";
echo 'sermon text in html=' . (preg_match('/ltimos\s+Sermones/ui', $html) ? 'yes' : 'no') . "\n";

if ($pos > 0) {
    $chunk = substr($html, $pos, 30000);
    preg_match_all('/<div class="brz-row__container[^"]*" data-brz-custom-id="([^"]+)"/', $chunk, $m);
    echo 'rows after heading: ' . implode(', ', array_slice($m[1], 0, 8)) . "\n";
}

$videos = wp_remote_get('https://www.youtube.com/feeds/videos.xml?channel_id=UCeqtzosFV3ewdkdukzTZ_vg');
echo 'youtube feed status=' . wp_remote_retrieve_response_code($videos) . "\n";
