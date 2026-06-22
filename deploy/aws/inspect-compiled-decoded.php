<?php
$raw = file_get_contents('/tmp/restore-compiled-5673.ser');
$json = base64_decode($raw, true);
echo 'decoded len=' . strlen($json) . ' lorem=' . (stripos($json, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
if (stripos($json, 'lorem ipsum') !== false) {
	$pos = stripos($json, 'lorem ipsum');
	echo substr($json, max(0, $pos - 150), 400) . "\n";
}
