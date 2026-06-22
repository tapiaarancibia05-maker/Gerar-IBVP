<?php
$raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$data = unserialize($raw);
$editor = json_decode(base64_decode($data['brizy-post']['editor_data'], true), true);

function first_section_subtitle($items) {
	foreach ($items as $item) {
		if (($item['type'] ?? '') === 'Section') {
			foreach ($item['value']['items'] ?? [] as $si) {
				foreach ($si['value']['items'] ?? [] as $w) {
					if (($w['type'] ?? '') !== 'Wrapper') {
						continue;
					}
					foreach ($w['value']['items'] ?? [] as $rt) {
						if (($rt['type'] ?? '') === 'RichText') {
							$text = $rt['value']['text'] ?? '';
							if (stripos($text, 'lorem ipsum') !== false) {
								return $text;
							}
						}
					}
				}
			}
		}
	}
	return '';
}

$old = first_section_subtitle($editor['items']);
file_put_contents('/tmp/distintivos-old-subtitle.html', $old);
echo 'old len=' . strlen($old) . "\n";
