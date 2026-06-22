<?php
$h = file_get_contents(__DIR__ . '/home3.html');
$pattern = '/(data-brz-custom-id="orn2LsmjIceq"[\s\S]*?<a class="brz-a brz-container-link"[^>]*><\/a><\/div>)(\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/div>\s*<\/section>)/';
echo preg_match($pattern, $h) ? "match\n" : "no\n";
$pos = strpos($h, 'data-brz-custom-id="bmj3ASYMHBQA"');
if ($pos !== false) {
	echo substr($h, $pos, 800) . "\n...\n";
	$end = strpos($h, '</section>', $pos);
	echo "tail:\n" . substr($h, $end - 200, 250) . "\n";
}
