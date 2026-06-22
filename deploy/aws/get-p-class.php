<?php
require '/var/www/html/wp-load.php';

const PAGE_ID = 5673;
const REPLACEMENT = 'Estos distintivos expresan las convicciones bíblicas que guían la enseñanza, el culto y la vida de nuestra congregación. Le invitamos a conocer cada tema con mayor detalle.';

$raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$data = unserialize($raw);
$editor = json_decode(base64_decode($data['brizy-post']['editor_data'], true), true);

foreach ($editor['items'] as $item) {
	if (($item['type'] ?? '') !== 'Section') {
		continue;
	}
	foreach ($item['value']['items'] ?? [] as $si) {
		foreach ($si['value']['items'] ?? [] as $w) {
			foreach ($w['value']['items'] ?? [] as $rt) {
				$text = $rt['value']['text'] ?? '';
				if (is_string($text) && stripos($text, 'lorem ipsum') !== false
					&& preg_match('/^(<p class="[^"]+">)/i', $text, $m)) {
					echo $m[1] . "\n";
				}
			}
		}
	}
}
