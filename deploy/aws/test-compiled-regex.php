<?php
$compiled_raw = file_get_contents('/tmp/restore-compiled-5673.ser');
$compiled_json = base64_decode($compiled_raw, true);

$pattern = '/<p class=\\\\"brz-fs-xs-im-19 brz-fs-sm-im-19 brz-fs-lg-19[^>]*><span style=\\\\"color: rgb\\(255, 255, 255\\); opacity: 1;\\\\">Lorem ipsum.*?magna aliqua\\.<\\\\\/span>.*?<\\\\\/p>/s';
$count = 0;
if (preg_match($pattern, $compiled_json, $m)) {
	echo "match len=" . strlen($m[0]) . "\n";
	echo substr($m[0], 0, 200) . "\n";
	$count = 1;
} else {
	echo "no match\n";
}
