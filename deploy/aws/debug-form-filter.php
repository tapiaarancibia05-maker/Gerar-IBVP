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
	$out = apply_filters('brizy_form_submit_data', $decoded, $form);
	echo "filter=ok count=" . count($out) . "\n";
} catch (Throwable $e) {
	echo 'filter=' . $e->getMessage() . "\n";
}
