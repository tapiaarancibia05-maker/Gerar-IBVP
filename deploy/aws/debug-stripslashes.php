<?php
require '/var/www/html/wp-load.php';

$fields = [
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Prueba Lab IBVP'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'prueba@example.com'],
];

$json = wp_json_encode($fields);
echo "json=$json\n";
$with = json_decode(stripslashes($json));
$without = json_decode($json);

foreach ($with as $i => $f) {
	echo "with $i label=[$f->label] value=[$f->value]\n";
}
foreach ($without as $i => $f) {
	echo "without $i label=[$f->label] value=[$f->value]\n";
}
