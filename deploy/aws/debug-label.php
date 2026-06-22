<?php
require '/var/www/html/wp-load.php';

$fields = [
	['name' => 'jx_ckoE0KILe', 'label' => 'Correo Electrónico', 'value' => 'prueba@example.com'],
];

$decoded = json_decode(wp_json_encode($fields));
$label = $decoded[0]->label;
$norm = remove_accents($label);
$norm = strtolower(trim($norm));
$norm = preg_replace('/\s+/', ' ', $norm);

echo 'raw=' . bin2hex($label) . "\n";
echo 'norm=[' . $norm . "]\n";
echo 'match=' . ($norm === 'correo electronico' ? 'yes' : 'no') . "\n";
