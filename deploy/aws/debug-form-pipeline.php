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

$api = new Brizy_Editor_Forms_Api();
$afterFile = $api->handleFileTypeFields($decoded, $form);

echo "after file fields=" . count($afterFile) . "\n";
foreach ($afterFile as $i => $field) {
	echo "$i props=" . implode(',', array_keys(get_object_vars($field))) . " label=" . ($field->label ?? '') . " type=" . ($field->type ?? '') . "\n";
}

try {
	IBVP_Contact_Forms::validate_submission($afterFile, $form);
	echo "validate=ok\n";
} catch (Throwable $e) {
	echo 'validate=' . $e->getMessage() . "\n";
}
