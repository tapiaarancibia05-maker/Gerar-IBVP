<?php
require '/var/www/html/wp-load.php';

const PAGE_ID = 5673;
const REPLACEMENT = 'Estos distintivos expresan las convicciones bíblicas que guían la enseñanza, el culto y la vida de nuestra congregación. Le invitamos a conocer cada tema con mayor detalle.';

function find_hero_subtitle(array $items): ?string {
	foreach ($items as $item) {
		if (($item['type'] ?? '') !== 'Section') {
			continue;
		}
		foreach ($item['value']['items'] ?? [] as $si) {
			foreach ($si['value']['items'] ?? [] as $w) {
				foreach ($w['value']['items'] ?? [] as $rt) {
					$text = $rt['value']['text'] ?? '';
					if (is_string($text) && stripos($text, 'lorem ipsum') !== false) {
						return $text;
					}
				}
			}
		}
		return null;
	}
	return null;
}

function build_new_subtitle(string $old): ?string {
	if (!preg_match('/^(<p class="[^"]+">)/i', $old, $m)) {
		return null;
	}
	return $m[1]
		. '<span style="color: rgb(255, 255, 255); opacity: 1;">'
		. htmlspecialchars(REPLACEMENT, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
		. '</span></p>';
}

function json_fragment(string $value): string {
	return substr(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 1, -1);
}

$brizy_raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$compiled_raw = file_get_contents('/tmp/restore-compiled-5673.ser');
$data = unserialize($brizy_raw);
$editor_json = base64_decode($data['brizy-post']['editor_data'], true);
$editor = json_decode($editor_json, true);
$old = find_hero_subtitle($editor['items']);
$new = $old ? build_new_subtitle($old) : null;

if ($old === null || $new === null) {
	fwrite(STDERR, "subtitle not found\n");
	exit(1);
}

$editor_json = str_replace(json_fragment($old), json_fragment($new), $editor_json, $editor_count);
if ($editor_count < 1) {
	fwrite(STDERR, "editor replace failed\n");
	exit(1);
}
$data['brizy-post']['editor_data'] = base64_encode($editor_json);

$compiled_json = base64_decode($compiled_raw, true);
$compiled_pattern = '/<p class=\\\\"brz-fs-xs-im-19 brz-fs-sm-im-19 brz-fs-lg-19[^>]*><span style=\\\\"color: rgb\\(255, 255, 255\\); opacity: 1;\\\\">Lorem ipsum.*?magna aliqua\\.<\\\\\/span>.*?<\\\\\/p>/s';
$compiled_json = preg_replace($compiled_pattern, json_fragment($new), $compiled_json, 1, $compiled_count);
if ($compiled_count < 1) {
	fwrite(STDERR, "compiled replace failed\n");
	exit(1);
}

json_decode($compiled_json);
if (json_last_error() !== JSON_ERROR_NONE) {
	fwrite(STDERR, 'compiled json invalid: ' . json_last_error_msg() . "\n");
	exit(1);
}

update_post_meta(PAGE_ID, 'brizy', serialize($data));
update_post_meta(PAGE_ID, 'brizy-compiled-sections', base64_encode($compiled_json));
update_post_meta(PAGE_ID, 'brizy-need-compile', '0');

$html = Brizy_Editor_Entity::get(PAGE_ID)->getCompiledHtml();
echo "editor=$editor_count compiled=$compiled_count html_len=" . strlen($html) . "\n";
echo 'lorem=' . (stripos($html, 'lorem ipsum') !== false ? 'yes' : 'no') . "\n";
echo 'new=' . (str_contains($html, 'convicciones bíblicas') ? 'yes' : 'no') . "\n";
