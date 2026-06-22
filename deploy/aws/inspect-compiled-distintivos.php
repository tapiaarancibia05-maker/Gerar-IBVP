<?php
$j = base64_decode(file_get_contents('/tmp/restore-compiled-5673.ser'), true);
echo 'len=' . strlen($j) . "\n";
echo 'Otros=' . (stripos($j, 'Otros Distintivos') !== false ? 'yes' : 'no') . "\n";
echo 'posts items=' . substr_count($j, 'brz-posts__item') . "\n";
echo 'form=' . (strpos($j, 'bMqnwaRe8URe') !== false ? 'yes' : 'no') . "\n";

$i = stripos($j, 'Otros Distintivos');
if ($i !== false) {
	echo substr($j, max(0, $i - 100), 400) . "\n";
}

$i2 = strpos($j, 'tTm28tDUfgmk');
if ($i2 !== false) {
	echo "--- column ---\n";
	echo substr($j, $i2, 800) . "\n";
}
