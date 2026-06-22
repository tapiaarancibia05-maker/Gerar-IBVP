<?php
require '/var/www/html/wp-load.php';
update_post_meta(5673, 'brizy', unserialize(file_get_contents('/tmp/restore-brizy-5673.ser')));
update_post_meta(5673, 'brizy-compiled-sections', file_get_contents('/tmp/restore-compiled-5673.ser'));
$h = Brizy_Editor_Post::get(5673)->getCompiledHtml();
$content = apply_filters('brizy_content', $h, Brizy_Editor_Project::get(), get_post(5673), 'body');

// simulate fix_distintivos_hero patterns manually on lorem content
$patterns = [
	'/<p class="brz-fs-xs-im-19[^>]*>.*?Lorem ipsum dolor sit amet, consectetur adipisicing elit,.*?et\s*dolore magna aliqua\..*?<\/p>/si',
	'/<p class="brz-fs-xs-im-19[^>]*>\s*<span[^>]*>Estos distintivos expresan las convicciones bíblicas.*?<\/p>/si',
];
foreach ($patterns as $i => $pattern) {
	$out = preg_replace($pattern, 'REPLACED', $content, 1, $count);
	echo "pattern $i count=$count len_delta=" . (strlen($out) - strlen($content)) . " sections_after=" . substr_count($out, 'brz-section') . "\n";
}

// apply filter twice like page reload
$c1 = IBVP_Brizy_Downloads::fix_distintivos_hero($content);
$c2 = IBVP_Brizy_Downloads::fix_distintivos_hero($c1);
echo "double fix len " . strlen($content) . ' -> ' . strlen($c1) . ' -> ' . strlen($c2) . "\n";
echo 'sections ' . substr_count($content, 'brz-section') . ' -> ' . substr_count($c2, 'brz-section') . "\n";
