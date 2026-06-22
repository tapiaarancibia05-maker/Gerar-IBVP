<?php
require '/var/www/html/wp-load.php';

$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm('bMqnwaRe8URe');

if (!$form) {
	echo "Form not found in FormManager\n";
	// list all forms
	if (method_exists($manager, 'getForms')) {
		$forms = $manager->getForms();
		echo 'all forms count=' . (is_array($forms) ? count($forms) : 'n/a') . "\n";
		foreach ((array)$forms as $f) {
			echo '  id=' . $f->getId() . ' name=' . $f->getName() . "\n";
		}
	}
	exit(1);
}

echo 'form id=' . $form->getId() . "\n";
echo 'form name=' . $form->getName() . "\n";
echo 'integrations count=' . count($form->getIntegrations()) . "\n\n";

foreach ($form->getIntegrations() as $i => $integration) {
	echo "=== Integration $i ===\n";
	echo 'class=' . get_class($integration) . "\n";
	echo 'completed=' . ($integration->isCompleted() ? 'yes' : 'no') . "\n";
	if (method_exists($integration, 'getEmailTo')) {
		echo 'emailTo=' . $integration->getEmailTo() . "\n";
	}
	if (method_exists($integration, 'getSubject')) {
		echo 'subject=' . $integration->getSubject() . "\n";
	}
	$vars = get_object_vars($integration);
	foreach (['emailTo', 'subject', 'fromEmail', 'replyTo', 'emailSubject'] as $key) {
		if (isset($vars[$key])) {
			echo "$key=" . $vars[$key] . "\n";
		}
	}
	echo "\n";
}

// project storage forms
$project = Brizy_Editor_Project::get();
$storage = Brizy_Editor_Storage_Project::instance();
echo "checking project meta...\n";
