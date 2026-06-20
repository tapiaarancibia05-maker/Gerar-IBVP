<?php
/**
 * Formularios CONTACTAR — producción IBVP.
 * Uso: php configure-ibvp-contact-forms.php  (desde raíz WordPress)
 */
$wpRoot = __DIR__;
if (!is_file($wpRoot . '/wp-load.php')) {
	fwrite(STDERR, "Ejecutar desde la raíz de WordPress.\n");
	exit(1);
}
require $wpRoot . '/wp-load.php';

if (!class_exists('Brizy_Editor_Forms_FormManager')) {
	fwrite(STDERR, "Brizy no está disponible.\n");
	exit(1);
}

$form_ids = [
	'mLdb1yRrcjF0',
	'guYUqsz53s2L',
	'bMqnwaRe8URe',
	'vDng_kiS1W1F',
];

$email_to = getenv('IBVP_CONTACT_EMAIL') ?: 'iglesiabiblicavalpo@gmail.com';
$subject = 'Nuevo contacto desde iglesiabiblicadevalparaiso.org';

$project = Brizy_Editor_Project::get();
$manager = new Brizy_Editor_Forms_FormManager($project);

foreach ($form_ids as $form_id) {
	$config = [
		'id' => $form_id,
		'hasEmailTemplate' => false,
		'emailTemplate' => null,
		'integrations' => [
			[
				'id' => 'wordpress',
				'completed' => true,
				'emailTo' => $email_to,
				'subject' => $subject,
				'fromEmail' => null,
				'fromName' => null,
				'replayTo' => null,
				'cc' => null,
				'bcc' => null,
				'metaData' => null,
			],
		],
	];

	$existing = $manager->getForm($form_id);
	if ($existing) {
		$manager->deleteFormById($form_id);
		echo "replaced $form_id\n";
	} else {
		echo "added $form_id\n";
	}

	$form = Brizy_Editor_Forms_Form::createFromSerializedData($config);
	$manager->addForm($form);
}

echo "project_post=" . $project->getWpPostId() . "\n";
echo "email_to=$email_to\n";
echo "forms_total=" . count($manager->getAllForms()) . "\n";
