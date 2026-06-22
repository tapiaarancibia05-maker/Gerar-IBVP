<?php
require '/var/www/html/wp-load.php';

$fields = [
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Prueba Lab IBVP'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'prueba@example.com'],
	['name' => 'rMsj_W62fkjO', 'label' => 'Teléfono o Celular', 'value' => '+56912345678'],
	['name' => 'nBf5WIfkJZ7E', 'label' => 'Comentarios', 'value' => 'Mensaje de prueba desde script de laboratorio IBVP.'],
];

$decoded = json_decode(wp_json_encode($fields));
$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm('bMqnwaRe8URe');

try {
	IBVP_Contact_Forms::validate_submission($decoded, $form);
	echo "validate=ok\n";
} catch (Throwable $e) {
	echo 'validate=' . $e->getMessage() . "\n";
}

// Also test with user-like data
$userFields = json_decode(wp_json_encode([
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Cristian Tapia'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'cri.tapiaa@duocuc.cl'],
	['name' => 'rMsj_W62fkjO', 'label' => 'Teléfono o Celular', 'value' => '+56993459690'],
	['name' => 'nBf5WIfkJZ7E', 'label' => 'Comentarios', 'value' => 'Hola, deseo contactar con la iglesia para más información.'],
]));
try {
	IBVP_Contact_Forms::validate_submission($userFields, $form);
	echo "user_validate=ok\n";
} catch (Throwable $e) {
	echo 'user_validate=' . $e->getMessage() . "\n";
}
