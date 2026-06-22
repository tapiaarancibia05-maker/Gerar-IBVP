<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
$body = substr($html, strpos($html, '<body'));
echo 'page=' . strlen($html) . ' body=' . strlen($body) . "\n";
echo 'sections=' . substr_count($body, '<section') . "\n";
echo 'posts=' . substr_count($body, 'brz-posts__item') . "\n";
echo 'evangelizar=' . substr_count($body, 'como-evangelizar') . "\n";
echo 'estos distintivos=' . (stripos($body, 'Estos distintivos expresan') !== false ? 'yes' : 'no') . "\n";
echo 'lorem=' . (stripos($body, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
