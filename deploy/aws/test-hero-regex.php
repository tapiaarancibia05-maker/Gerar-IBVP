<?php
require '/var/www/html/wp-load.php';
update_post_meta(5673, 'brizy', unserialize(file_get_contents('/tmp/restore-brizy-5673.ser')));
update_post_meta(5673, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
$h = Brizy_Editor_Post::get(5673)->getCompiledHtml();
echo 'lorem=' . substr_count($h, 'Lorem ipsum') . "\n";
echo 'et dolore=' . substr_count($h, 'et dolore magna aliqua') . "\n";

// test regex damage
$content = apply_filters('brizy_content', $h, Brizy_Editor_Project::get(), get_post(5673), 'body');
$before = strlen($content);
$content2 = IBVP_Brizy_Downloads::fix_distintivos_hero($content);
echo 'before fix=' . $before . ' after=' . strlen($content2) . ' sections before=' . substr_count($content, 'brz-section') . ' after=' . substr_count($content2, 'brz-section') . "\n";
