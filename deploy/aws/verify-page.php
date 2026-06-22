<?php
$pages = [
    'como-evangelizar-a-los-hijos' => 'evangelizar',
    'divorcio-y-nuevo-matrimonio' => 'divorcio',
    'el-catolicismo-romano' => 'catolicismo',
    'declaracion-ligonier-sobre-cristologia' => 'ligonier',
];
foreach ($pages as $slug => $label) {
    echo "=== $label ===\n";
    $html = file_get_contents('http://127.0.0.1/' . $slug . '/');
    $sg = strpos($html, 'ibvp-sermon-grid');
    $ag = strpos($html, 'ibvp-article-grid');
    $od = strpos($html, 'data-brz-custom-id="vFQPv3a2EyWM"');
    $ua = 0;
    if (preg_match('/data-brz-custom-id="zCi2gYCSMLQ7"[^>]*>.*?<div data-brz-translate-text="1">/s', $html, $m, PREG_OFFSET_CAPTURE)) {
        $ua = $m[0][1];
    }
    $re = 0;
    if (preg_match('/>Reuniones</s', $html, $m2, PREG_OFFSET_CAPTURE)) {
        $re = $m2[0][1];
    }
    echo 'sermon=' . ($sg !== false ? 'yes@' . $sg : 'no') . "\n";
    echo 'article=' . ($ag !== false ? 'yes@' . $ag : 'no') . "\n";
    echo 'servicio=' . (stripos($html, 'Servicio Dominical') !== false ? 'yes' : 'no') . "\n";
    if ($sg !== false && $od !== false) {
        echo 'sermon_after_distintivos=' . ($sg > $od ? 'yes' : 'no') . "\n";
    }
    if ($ag !== false && $ua > 0) {
        echo 'article_after_ultimos=' . ($ag > $ua ? 'yes' : 'no') . "\n";
    }
    if ($ag !== false && $re > 0) {
        echo 'article_before_reuniones=' . ($ag < $re ? 'yes' : 'no') . "\n";
    }
}
