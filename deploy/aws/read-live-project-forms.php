<?php
require '/var/www/html/wp-load.php';
$project = Brizy_Editor_Project::get();
$raw = get_post_meta($project->getWpPostId(), 'brizy-project', true);
if (is_array($raw) && isset($raw['forms'])) {
	echo 'forms in project: ' . count($raw['forms']) . "\n";
	foreach ($raw['forms'] as $id => $form) {
		echo "\n=== FORM $id ===\n";
		if (isset($form['integrations'])) {
			foreach ($form['integrations'] as $int) {
				echo 'integration id=' . ($int['id'] ?? '?') . "\n";
				echo '  emailTo=' . ($int['emailTo'] ?? 'n/a') . "\n";
				echo '  subject=' . ($int['subject'] ?? 'n/a') . "\n";
				echo '  completed=' . json_encode($int['completed'] ?? null) . "\n";
			}
		}
	}
} else {
	echo "no forms in brizy-project meta\n";
	// dump keys
	if (is_array($raw)) echo 'keys: ' . implode(', ', array_keys($raw)) . "\n";
}
