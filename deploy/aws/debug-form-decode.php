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
echo 'decoded_count=' . count($decoded) . "\n";
foreach ($decoded as $i => $field) {
	echo "$i label=" . ($field->label ?? '') . " value=" . ($field->value ?? '') . " is_object=" . (is_object($field) ? 'yes' : 'no') . "\n";
}

$manager = new Brizy_Editor_Forms_FormManager(Brizy_Editor_Project::get());
$form = $manager->getForm('bMqnwaRe8URe');

try {
	apply_filters('brizy_form_submit_data', $decoded, $form);
	echo "validation=pass\n";
} catch (Throwable $e) {
	echo 'validation=' . $e->getMessage() . "\n";
}
