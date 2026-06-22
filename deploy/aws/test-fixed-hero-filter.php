<?php
require '/var/www/html/wp-load.php';
update_post_meta(5673, 'brizy', unserialize(file_get_contents('/tmp/restore-brizy-5673.ser')));
update_post_meta(5673, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
$h = Brizy_Editor_Post::get(5673)->getCompiledHtml();
$content = apply_filters('brizy_content', $h, Brizy_Editor_Project::get(), get_post(5673), 'body');
$fixed = IBVP_Brizy_Downloads::fix_distintivos_hero($content);
echo 'before=' . strlen($content) . ' after=' . strlen($fixed) . "\n";
echo 'sections before=' . substr_count($content, 'brz-section') . ' after=' . substr_count($fixed, 'brz-section') . "\n";
echo 'posts before=' . substr_count($content, 'brz-posts__item') . ' after=' . substr_count($fixed, 'brz-posts__item') . "\n";
echo 'has evangelizar=' . (stripos($fixed, 'como-evangelizar') !== false ? 'yes' : 'no') . "\n";
