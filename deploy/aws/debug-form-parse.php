<?php
require '/var/www/html/wp-load.php';

$fields = [
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Prueba Lab IBVP'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'prueba@example.com'],
	['name' => 'rMsj_W62fkjO', 'label' => 'Teléfono o Celular', 'value' => '+56912345678'],
	['name' => 'nBf5WIfkJZ7E', 'label' => 'Comentarios', 'value' => 'Mensaje de prueba desde script de laboratorio IBVP.'],
];

$values = ['name' => '', 'email' => '', 'phone' => '', 'comments' => ''];

foreach ($fields as $field) {
	if (is_array($field)) {
		$field = (object) $field;
	}
	$label = remove_accents($field->label);
	$label = strtolower(trim($label));
	$label = preg_replace('/\s+/', ' ', $label);
	$value = trim($field->value);
	$type = isset($field->type) ? (string) $field->type : '';

	echo "label=[$label] type=[$type] value=[$value]\n";

	if ($label === 'nombre y apellido' || $type === 'Text') {
		$values['name'] = $value;
	} elseif ($label === 'correo electronico' || $type === 'Email') {
		$values['email'] = $value;
	} elseif ($label === 'telefono o celular' || $type === 'Tel') {
		$values['phone'] = $value;
	} elseif ($label === 'comentarios' || $type === 'Paragraph') {
		$values['comments'] = $value;
	}
}

echo 'parsed=' . json_encode($values) . "\n";
echo 'email_valid=' . json_encode(filter_var($values['email'], FILTER_VALIDATE_EMAIL)) . "\n";
