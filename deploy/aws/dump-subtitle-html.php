<?php
$html = file_get_contents('http://127.0.0.1/distintivos/');
$pos = strpos($html, 'pvpDMOTyADfP');
if ($pos === false) {
	echo "no pvpDMOTyADfP\n";
	exit;
}
echo substr($html, max(0, $pos - 200), 1200) . "\n";
