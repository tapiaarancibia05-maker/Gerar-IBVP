<?php
require '/var/www/html/wp-load.php';
$html = file_get_contents('http://127.0.0.1/distintivos/');
echo 'len=' . strlen($html) . "\n";
echo 'brz-root=' . (strpos($html, 'brz-root') !== false ? 'yes' : 'no') . "\n";
$body = substr($html, strpos($html, '<body'));
echo 'body len=' . strlen($body) . "\n";
echo 'section tags=' . preg_match_all('/<section[^>]+class="[^"]*brz-section/', $body) . "\n";
echo 'forms=' . substr_count($body, 'brz-forms2') . "\n";
echo 'brizy len=' . strlen((string)get_post_meta(5673, 'brizy', true)) . "\n";
