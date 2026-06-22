<?php
require '/var/www/html/wp-load.php';

$fields = [
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Prueba Lab IBVP'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'prueba@example.com'],
	['name' => 'rMsj_W62fkjO', 'label' => 'Teléfono o Celular', 'value' => '+56912345678'],
	['name' => 'nBf5WIfkJZ7E', 'label' => 'Comentarios', 'value' => 'Mensaje de prueba desde script de laboratorio IBVP.'],
];

$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm('bMqnwaRe8URe');

try {
	$result = apply_filters('brizy_form_submit_data', $fields, $form);
	echo "ok fields=" . count($result) . "\n";
} catch (Throwable $e) {
	echo 'error=' . $e->getMessage() . "\n";
}
