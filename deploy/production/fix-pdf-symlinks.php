<?php
/**
 * Symlinks PDF por slug — ejecutable vía web (sin bash).
 */
$wpRoot = __DIR__;
$dir = $wpRoot . '/wp-content/uploads/2021/01';
if (!is_dir($dir)) {
	echo "FAIL dir missing: $dir\n";
	exit(1);
}

$map = [
	'como-evangelizar-a-los-hijos' => 'Co*mo-Evangelizar-a-los-Hijos.pdf',
	'divorcio-y-nuevo-matrimonio' => 'Divorcio-y-Nuevo-Matrimonio.pdf',
	'el-catolicismo-romano' => 'El-Catolicismo-Romano.pdf',
	'el-don-de-lenguas' => 'El-Don-de-Lenguas.pdf',
	'el-liderazgo-de-ancianos-biblico' => 'El-Liderazgo-de-Ancianos-Bi*blico.pdf',
	'el-lugar-del-senorio-de-cristo-en-la-salvacion' => 'El-Sen*o-de-Cristo.pdf',
	'el-rol-de-las-mujeres' => 'El-Rol-de-las-Mujeres.pdf',
	'la-disciplina-de-la-iglesia' => 'La-Disciplina-de-la-Iglesia.pdf',
	'la-soberania-de-dios-en-la-salvacion' => 'La-Soberan*a-de-Dios*.pdf',
	'matrimonio-y-sexualidad' => 'Matrimonio-y-Sexualidad.pdf',
	'membresia-en-la-iglesia' => 'Membres*a-en-la-Iglesia.pdf',
];

function ibvp_glob_one(string $dir, string $pattern): ?string
{
	$matches = glob($dir . '/' . $pattern);
	return ($matches && is_file($matches[0])) ? basename($matches[0]) : null;
}

$linked = 0;
foreach ($map as $slug => $pattern) {
	$target = ibvp_glob_one($dir, $pattern);
	if (!$target) {
		echo "skip $slug (target not found)\n";
		continue;
	}
	$link = $dir . '/' . $slug . '.pdf';
	if (file_exists($link)) {
		echo "exists $slug.pdf\n";
		continue;
	}
	if (@symlink($target, $link)) {
		echo "linked $slug.pdf -> $target\n";
		$linked++;
	} else {
		echo "fail link $slug.pdf\n";
	}
}
echo "linked_count=$linked\n";
