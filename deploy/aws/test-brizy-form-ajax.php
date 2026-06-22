<?php
/**
 * Prueba envío AJAX del formulario Brizy (simula POST del navegador).
 * Uso: sudo -u www-data php test-brizy-form-ajax.php [form_id]
 */
require '/var/www/html/wp-load.php';

$form_id = $argv[1] ?? 'bMqnwaRe8URe';
$fields = [
	['name' => 'f_NC4eFOuPMp', 'label' => 'Nombre y Apellido', 'type' => 'Text', 'value' => 'Prueba Lab IBVP'],
	['name' => 'wAgo3XLDoEtS', 'label' => 'Correo Electrónico', 'type' => 'Email', 'value' => 'prueba@example.com'],
	['name' => 'pKvnCImPJva_', 'label' => 'Teléfono o Celular', 'type' => 'Tel', 'value' => '+56912345678'],
	['name' => 'zOdzRzQfvJIs', 'label' => 'Comentarios', 'type' => 'Paragraph', 'value' => 'Mensaje de prueba desde script de laboratorio IBVP.'],
];

$_REQUEST['action'] = 'brizy_submit_form';
$_REQUEST['form_id'] = $form_id;
$_REQUEST['data'] = wp_json_encode($fields);

$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm($form_id);
if (!$form) {
	echo "form_not_found=$form_id\n";
	exit(1);
}

echo 'form_found=yes integrations=' . count($form->getIntegrations()) . "\n";
foreach ($form->getIntegrations() as $integration) {
	echo '  completed=' . json_encode($integration->isCompleted());
	if (method_exists($integration, 'getEmailTo')) {
		echo ' emailTo=' . $integration->getEmailTo();
	}
	echo "\n";
}

ob_start();
try {
	do_action('wp_ajax_nopriv_brizy_submit_form');
} catch (Throwable $e) {
	echo 'exception=' . $e->getMessage() . "\n";
}
$out = ob_get_clean();
echo "response=$out\n";
