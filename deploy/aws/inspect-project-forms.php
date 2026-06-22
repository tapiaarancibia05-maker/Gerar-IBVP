<?php
require '/var/www/html/wp-load.php';

$project = Brizy_Editor_Project::get();
$forms_data = $project->getMetaValue('forms');
echo 'forms meta type=' . gettype($forms_data) . "\n";

if (is_array($forms_data)) {
	echo 'form ids: ' . implode(', ', array_keys($forms_data)) . "\n\n";
	if (isset($forms_data['bMqnwaRe8URe'])) {
		echo json_encode($forms_data['bMqnwaRe8URe'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
	} else {
		foreach ($forms_data as $id => $form) {
			if (str_contains(json_encode($form), 'bMqnwaRe8URe')) {
				echo "found in $id\n";
				echo json_encode($form, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
			}
		}
	}
}

$manager = new Brizy_Editor_Forms_FormManager($project);
$form = $manager->getForm('bMqnwaRe8URe');
if ($form) {
	echo "\nFormManager form found\n";
	echo 'integrations=' . count($form->getIntegrations()) . "\n";
	foreach ($form->getIntegrations() as $integration) {
		echo get_class($integration) . ' completed=' . ($integration->isCompleted() ? 'yes' : 'no') . "\n";
		if (method_exists($integration, 'getEmailTo')) {
			echo '  emailTo: ' . $integration->getEmailTo() . "\n";
		}
		if (method_exists($integration, 'getSubject')) {
			echo '  subject: ' . $integration->getSubject() . "\n";
		}
	}
} else {
	echo "\nFormManager: form NOT found\n";
}

// wp_mail / admin email
echo "\nadmin_email=" . get_option('admin_email') . "\n";
echo "siteurl=" . get_option('siteurl') . "\n";
