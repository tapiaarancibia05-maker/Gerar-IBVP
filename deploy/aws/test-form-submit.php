<?php
require '/var/www/html/wp-load.php';

$form_id = $argv[1] ?? 'bMqnwaRe8URe';
$fields = [
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Prueba Lab'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'test@example.com'],
	['name' => 'rMsj_W62fkjO', 'label' => 'Teléfono o Celular', 'value' => '+56912345678'],
	['name' => 'nBf5WIfkJZ7E', 'label' => 'Comentarios', 'value' => 'Mensaje de prueba IBVP lab'],
];

$_REQUEST['form_id'] = $form_id;
$_REQUEST['data'] = wp_json_encode($fields);

$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm($form_id);
echo 'form_found=' . ($form ? 'yes' : 'no') . "\n";
if ($form) {
	echo 'integrations=' . count($form->getIntegrations()) . "\n";
}
