<?php
$html = file_get_contents('http://127.0.0.1/declaracion-ligonier-sobre-cristologia/');
foreach (['nIpQHrRAOpzL', 'b0UjGoW8udJN', 'dLkUtGDEpRnp'] as $contact_id) {
    $pattern = '/(<div class="brz-rich-text[^"]*"[^>]*data-brz-custom-id="' . preg_quote($contact_id, '/') . '"[^>]*>\s*<div data-brz-translate-text="1">)(.*?)(<\/div>\s*<\/div>)/si';
    if (preg_match($pattern, $html, $match)) {
        echo $contact_id . ': ' . substr(strip_tags($match[2]), 0, 120) . "\n";
    } else {
        echo $contact_id . ": NO MATCH\n";
    }
}
