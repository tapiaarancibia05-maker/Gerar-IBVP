<?php
$raw = file_get_contents('/tmp/restore-compiled-5673.ser');
echo 'raw len=' . strlen($raw) . "\n";
echo 'raw start=' . substr($raw, 0, 80) . "\n";

$decoded = base64_decode($raw, true);
echo 'b64 decode ok=' . ($decoded !== false ? 'yes' : 'no') . ' len=' . strlen((string)$decoded) . "\n";
echo 'decoded start=' . substr((string)$decoded, 0, 80) . "\n";

$json = json_decode($decoded ?: $raw, true);
echo 'json type=' . gettype($json) . "\n";
if (is_array($json)) {
	echo 'keys=' . implode(',', array_keys($json)) . "\n";
	if (isset($json['blocks'])) {
		echo 'blocks count=' . count($json['blocks']) . "\n";
		foreach ($json['blocks'] as $i => $b) {
			$html_len = strlen($b['html'] ?? '');
			echo "  block $i id=" . ($b['id'] ?? '?') . " html_len=$html_len\n";
		}
	}
}
