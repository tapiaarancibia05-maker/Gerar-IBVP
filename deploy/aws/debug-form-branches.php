<?php
require '/var/www/html/wp-load.php';

$fields = [
	['name' => 'cnlAQZ0SZSjy', 'label' => 'Nombre y Apellido', 'value' => 'Prueba Lab IBVP'],
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'prueba@example.com'],
	['name' => 'rMsj_W62fkjO', 'label' => 'Teléfono o Celular', 'value' => '+56912345678'],
	['name' => 'nBf5WIfkJZ7E', 'label' => 'Comentarios', 'value' => 'Mensaje de prueba desde script de laboratorio IBVP.'],
];

$decoded = json_decode(wp_json_encode($fields));
$values = ['name' => '', 'email' => '', 'phone' => '', 'comments' => ''];

foreach ($decoded as $field) {
	if (is_array($field)) {
		$field = (object) $field;
	}
	$label = remove_accents((string) $field->label);
	$label = strtolower(trim($label));
	$label = preg_replace('/\s+/', ' ', $label) ?? $label;
	$value = trim((string) $field->value);
	$type = isset($field->type) ? (string) $field->type : '';

	$branch = 'none';
	if ($label === 'nombre y apellido' || $type === 'Text') {
		$values['name'] = $value;
		$branch = 'name';
	} elseif ($label === 'correo electronico' || $type === 'Email') {
		$values['email'] = $value;
		$branch = 'email';
	} elseif ($label === 'telefono o celular' || $type === 'Tel') {
		$values['phone'] = $value;
		$branch = 'phone';
	} elseif ($label === 'comentarios' || $type === 'Paragraph') {
		$values['comments'] = $value;
		$branch = 'comments';
	}
	echo "branch=$branch label=[$label] type=[$type]\n";
}

echo 'final=' . json_encode($values) . "\n";
