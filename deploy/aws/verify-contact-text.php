<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
echo 'lorem=' . (stripos($html, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
echo 'si desea=' . (stripos($html, 'Si desea profundizar en alguno de estos temas') !== false ? 'yes' : 'no') . "\n";
echo 'con gusto=' . (stripos($html, 'Con gusto responderemos sus preguntas') !== false ? 'yes' : 'no') . "\n";
echo 'sections=' . substr_count($html, '<section') . "\n";
echo 'posts=' . substr_count($html, 'brz-posts__item') . "\n";
