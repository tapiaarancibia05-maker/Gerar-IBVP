<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
$pos = stripos($html, 'Contáctenos');
echo substr($html, max(0, $pos - 100), 2500);
