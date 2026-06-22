<?php
/**
 * Prueba validación del formulario CONTACTAR (servidor).
 */
require '/var/www/html/wp-load.php';

$form_id = $argv[1] ?? 'bMqnwaRe8URe';
$cases = [
	'empty' => [
		['name' => 'f_NC4eFOuPMp', 'label' => 'Nombre y Apellido', 'type' => 'Text', 'value' => ''],
		['name' => 'wAgo3XLDoEtS', 'label' => 'Correo Electrónico', 'type' => 'Email', 'value' => ''],
		['name' => 'pKvnCImPJva_', 'label' => 'Teléfono o Celular', 'type' => 'Tel', 'value' => ''],
		['name' => 'zOdzRzQfvJIs', 'label' => 'Comentarios', 'type' => 'Paragraph', 'value' => ''],
	],
	'valid' => [
		['name' => 'f_NC4eFOuPMp', 'label' => 'Nombre y Apellido', 'type' => 'Text', 'value' => 'Juan Pérez'],
		['name' => 'wAgo3XLDoEtS', 'label' => 'Correo Electrónico', 'type' => 'Email', 'value' => 'juan.perez@example.com'],
		['name' => 'pKvnCImPJva_', 'label' => 'Teléfono o Celular', 'type' => 'Tel', 'value' => '+56 9 1234 5678'],
		['name' => 'zOdzRzQfvJIs', 'label' => 'Comentarios', 'type' => 'Paragraph', 'value' => 'Deseo conocer más sobre la congregación y sus reuniones.'],
	],
];

$case = $argv[2] ?? 'empty';
$fields = array_map(function ($row) {
	return (object) $row;
}, $cases[$case] ?? $cases['empty']);

$_REQUEST['action'] = 'brizy_submit_form';
$_REQUEST['form_id'] = $form_id;
$_REQUEST['data'] = wp_json_encode($fields);

ob_start();
try {
	do_action('wp_ajax_nopriv_brizy_submit_form');
} catch (Throwable $e) {
	echo 'exception=' . $e->getMessage() . "\n";
}
echo trim(ob_get_clean()) . "\n";
