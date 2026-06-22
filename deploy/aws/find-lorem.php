<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
$pos = stripos($html, 'lorem ipsum');
echo $pos === false ? "none\n" : substr($html, max(0, $pos - 100), 300) . "\n";
