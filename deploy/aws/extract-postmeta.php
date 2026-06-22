<?php
$sql_file = $argv[1] ?? '';
$post_id = (int) ($argv[2] ?? 5673);
$meta_key = $argv[3] ?? 'brizy';

if ($sql_file === '' || !is_readable($sql_file)) {
	fwrite(STDERR, "usage: php extract-postmeta.php <dump.sql> [post_id] [meta_key]\n");
	exit(1);
}

$fh = fopen($sql_file, 'rb');
if ($fh === false) {
	exit(1);
}

$prefix = ",'$meta_key','";
$needle = ",$post_id,'$meta_key','";
$found = '';

while (($line = fgets($fh)) !== false) {
	if (!str_contains($line, $needle)) {
		continue;
	}

	$pos = strpos($line, $needle);
	if ($pos === false) {
		continue;
	}

	$start = $pos + strlen($needle);
	$value = '';
	$escaped = false;
	$len = strlen($line);
	for ($i = $start; $i < $len; $i++) {
		$ch = $line[$i];
		if ($escaped) {
			$value .= $ch;
			$escaped = false;
			continue;
		}
		if ($ch === '\\') {
			$escaped = true;
			continue;
		}
		if ($ch === "'") {
			break;
		}
		$value .= $ch;
	}

	$found = $value;
	break;
}
fclose($fh);

if ($found === '') {
	fwrite(STDERR, "not found\n");
	exit(1);
}

$out = $argv[4] ?? 'php://stdout';
file_put_contents($out, $found);
fwrite(STDERR, 'extracted len=' . strlen($found) . "\n");
