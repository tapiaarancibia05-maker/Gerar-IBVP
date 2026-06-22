<?php
require '/var/www/html/wp-load.php';

$page_id = 5673;
$brizy_raw = file_get_contents('/tmp/restore-brizy-5673.ser');
$compiled_raw = file_get_contents('/tmp/restore-compiled-5673.ser');
update_post_meta($page_id, 'brizy', $brizy_raw);
update_post_meta($page_id, 'brizy-compiled-sections', $compiled_raw);
update_post_meta($page_id, 'brizy-need-compile', '0');

$html = file_get_contents('http://127.0.0.1/distintivos/');
echo 'http len=' . strlen($html) . "\n";
echo 'brz-section=' . substr_count($html, 'brz-section') . "\n";
echo 'nuestra=' . (str_contains($html, 'nuestra Iglesia') ? 'yes' : 'no') . "\n";
echo 'empty root=' . (str_contains($html, 'brz-root__container-page" ></div>') ? 'yes' : 'no') . "\n";
