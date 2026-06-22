<?php
require '/var/www/html/wp-load.php';
$html = file_get_contents('http://127.0.0.1/distintivos/');
$posts_id = 'cGZTgCIqckLM';
if (!preg_match('/<div class="brz-posts__pagination">[\s\S]*?<\/div>/', $html, $match, PREG_OFFSET_CAPTURE)) {
    echo "no pagination\n";
    exit(1);
}
$pagination = $match[0][0];
$offset = $match[0][1];
$updated = substr($html, 0, $offset) . substr($html, $offset + strlen($pagination));
$posts_pos = strpos($updated, 'data-brz-custom-id="' . $posts_id . '"');
$last_item = strrpos($updated, '<div class="brz-posts__item">', $posts_pos);
echo "posts_pos=$posts_pos last_item=$last_item\n";
if (!preg_match('/<div\b/', $updated, $m, PREG_OFFSET_CAPTURE, $last_item)) {
    echo "no div at start\n";
    exit(1);
}
echo "div match at {$m[0][1]} expected $last_item\n";
$ref = new ReflectionClass('IBVP_Brizy_Downloads');
$method = $ref->getMethod('normalize_posts_pagination');
$method->setAccessible(true);
$fixed = $method->invoke(null, $html, $posts_id);
$p = strpos($fixed, '<div class="brz-posts__pagination">');
echo substr($fixed, $p - 100, 200), "\n";
