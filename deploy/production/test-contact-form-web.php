<?php
/**
 * Prueba envío formulario Brizy en producción — one-shot web.
 */
declare(strict_types=1);

const IBVP_FORM_TEST_TOKEN = '__TOKEN__';

header('Content-Type: application/json; charset=utf-8');
@set_time_limit(120);

if (($_GET['k'] ?? '') !== IBVP_FORM_TEST_TOKEN) {
	http_response_code(403);
	echo json_encode(['error' => 'forbidden']);
	exit;
}

define('WP_USE_THEMES', false);
require __DIR__ . '/wp-load.php';

$form_id = 'bMqnwaRe8URe';
$fields = [
	['name' => 'f_NC4eFOuPMp', 'label' => 'Nombre y Apellido', 'type' => 'Text', 'value' => 'Prueba Contacto IBVP'],
	['name' => 'wAgo3XLDoEtS', 'label' => 'Correo Electrónico', 'type' => 'Email', 'value' => 'prueba.contacto@example.com'],
	['name' => 'pKvnCImPJva_', 'label' => 'Teléfono o Celular', 'type' => 'Tel', 'value' => '+56987654321'],
	['name' => 'zOdzRzQfvJIs', 'label' => 'Comentarios', 'type' => 'Paragraph', 'value' => 'Mensaje de prueba automatizado desde diagnostico IBVP produccion.'],
];

$_REQUEST['action'] = 'brizy_submit_form';
$_REQUEST['form_id'] = $form_id;
$_REQUEST['data'] = wp_json_encode($fields);

$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm($form_id);
if (!$form) {
	echo json_encode(['error' => 'form_not_found', 'form_id' => $form_id]);
	@unlink(__FILE__);
	exit;
}

ob_start();
try {
	do_action('wp_ajax_nopriv_brizy_submit_form');
} catch (Throwable $e) {
	ob_end_clean();
	echo json_encode(['error' => 'exception', 'message' => $e->getMessage()]);
	@unlink(__FILE__);
	exit;
}
$response = ob_get_clean();

@unlink(__FILE__);
echo json_encode([
	'form_id' => $form_id,
	'integrations' => count($form->getIntegrations()),
	'response' => $response,
], JSON_UNESCAPED_UNICODE);
