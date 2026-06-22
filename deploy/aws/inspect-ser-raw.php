<?php
$raw = file_get_contents('/tmp/restore-brizy-5673.ser');
echo 'len=' . strlen($raw) . "\n";
echo 'start=' . substr($raw, 0, 120) . "\n";

$un = @unserialize($raw);
echo 'unserialize type=' . gettype($un) . "\n";
if (is_array($un)) {
	echo 'keys=' . implode(',', array_keys($un)) . "\n";
	if (isset($un['editor_data'])) echo 'editor_data len=' . strlen($un['editor_data']) . "\n";
}
