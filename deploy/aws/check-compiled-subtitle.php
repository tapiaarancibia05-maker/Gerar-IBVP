<?php
$old = file_get_contents('/tmp/distintivos-old-subtitle.html');
$compiled = file_get_contents('/tmp/restore-compiled-5673.ser');
echo 'old in compiled: ' . (str_contains($compiled, $old) ? 'exact yes' : 'exact no') . "\n";
if (stripos($compiled, 'Lorem ipsum dolor sit amet, consectetur adipisicing elit,') !== false) {
	echo "found lorem fragment yes\n";
	$pos = stripos($compiled, 'Lorem ipsum dolor sit amet, consectetur adipisicing elit,');
	echo substr($compiled, max(0, $pos - 200), 500) . "\n";
}
