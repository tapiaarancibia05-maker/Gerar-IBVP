<?php
require '/var/www/html/wp-load.php';

$fields = [
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Prueba Lab IBVP'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'prueba@example.com'],
	['name' => 'rMsj_W62fkjO', 'label' => 'Teléfono o Celular', 'value' => '+56912345678'],
	['name' => 'nBf5WIfkJZ7E', 'label' => 'Comentarios', 'value' => 'Mensaje de prueba desde script de laboratorio IBVP.'],
];

$_REQUEST['data'] = wp_json_encode($fields);
$decoded = json_decode(stripslashes($_REQUEST['data']));

$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm('bMqnwaRe8URe');

echo 'form_id=' . $form->getId() . "\n";

try {
	apply_filters('brizy_form_submit_data', $decoded, $form);
	echo "ok\n";
} catch (Throwable $e) {
	echo 'err=' . $e->getMessage() . "\n";
}

// Browser-like payload with types and real field names
$browser = json_decode(wp_json_encode([
	['name' => 'f_NC4eFOuPMp', 'label' => 'Nombre y Apellido', 'type' => 'Text', 'value' => 'Prueba Lab IBVP'],
	['name' => 'wAgo3XLDoEtS', 'label' => 'Correo Electrónico', 'type' => 'Email', 'value' => 'prueba@example.com'],
	['name' => 'pKvnCImPJva_', 'label' => 'Teléfono o Celular', 'type' => 'Tel', 'value' => '+56912345678'],
	['name' => 'zOdzRzQfvJIs', 'label' => 'Comentarios', 'type' => 'Paragraph', 'value' => 'Mensaje de prueba desde script de laboratorio IBVP.'],
]));
try {
	apply_filters('brizy_form_submit_data', $browser, $form);
	echo "browser_ok\n";
} catch (Throwable $e) {
	echo 'browser_err=' . $e->getMessage() . "\n";
}
