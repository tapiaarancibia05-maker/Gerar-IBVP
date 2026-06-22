<?php
require '/var/www/html/wp-load.php';

echo 'ajax_action=' . Brizy_Editor::prefix() . '_submit_form' . "\n";

$project = Brizy_Editor_Project::get();
echo 'project_post=' . $project->getWpPostId() . "\n";

$raw = get_post_meta($project->getWpPostId(), 'brizy-project', true);
if (is_array($raw) && isset($raw['forms'])) {
	echo 'forms_count=' . count($raw['forms']) . "\n";
	foreach (array_keys($raw['forms']) as $id) {
		echo "  form_id=$id\n";
	}
} else {
	echo "forms_count=0\n";
}

$pages = ['/', '/quienes-somos/', '/distintivos/', '/el-catolicismo-romano/'];
foreach ($pages as $path) {
	$html = file_get_contents('http://127.0.0.1' . $path);
	preg_match_all('/data-brz-form-id="([^"]+)"/', $html, $m);
	$ids = array_unique($m[1] ?? []);
	echo "page=$path forms=" . implode(',', $ids) . "\n";
}
