<?php
require '/var/www/html/wp-load.php';

$post_id = (int) ($argv[1] ?? 7686);
$form_id = $argv[2] ?? 'mLdb1yRrcjF0';

// Temporarily switch to that project's forms by reading meta directly
$raw = get_post_meta($post_id, 'brizy-project', true);
$form_data = $raw['forms'][$form_id] ?? null;
if (!$form_data) {
	echo "no form data\n";
	exit(1);
}

$form = Brizy_Editor_Forms_Form::createFromSerializedData($form_data);
echo 'form_id=' . $form->getId() . "\n";
echo 'integrations=' . count($form->getIntegrations()) . "\n";
foreach ($form->getIntegrations() as $i => $int) {
	echo "  [$i] class=" . get_class($int) . " completed=" . json_encode($int->isCompleted()) . " emailTo=" . (method_exists($int, 'getEmailTo') ? $int->getEmailTo() : 'n/a') . "\n";
}
