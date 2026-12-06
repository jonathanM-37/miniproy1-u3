<?php
// Generador de imágenes de muestra para productos (PNGs válidos)
$dir = __DIR__ . '/../storage/app/public/productos';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$colors = [
    ['bg' => [79, 70, 229],   'name' => 'sample.png',        'label' => 'PRODUCTO',    'sub' => 'TiendaOnline E-Commerce'],
    ['bg' => [14, 165, 233],  'name' => 'laptop.png',        'label' => 'LAPTOP PRO',  'sub' => 'Alta Gama Gaming & Office'],
    ['bg' => [16, 185, 129],  'name' => 'mouse.png',         'label' => 'ACCESORIO',   'sub' => 'Periférico Inalámbrico'],
    ['bg' => [245, 158, 11],  'name' => 'monitor.png',       'label' => 'MONITOR 4K',  'sub' => 'Pantalla IPS Curva'],
];

foreach ($colors as $item) {
    $w = 600;
    $h = 400;
    $img = imagecreatetruecolor($w, $h);

    $bgColor = imagecolorallocate($img, $item['bg'][0], $item['bg'][1], $item['bg'][2]);
    $white   = imagecolorallocate($img, 255, 255, 255);
    $dark    = imagecolorallocate($img, 20, 20, 40);
    $lightBg = imagecolorallocate($img, 245, 247, 250);
    $accent  = imagecolorallocate($img, 220, 230, 255);

    // Fondo degradado suave / tarjeta
    imagefilledrectangle($img, 0, 0, $w, $h, $lightBg);

    // Bloque central de color del producto
    imagefilledrectangle($img, 40, 30, $w - 40, 280, $bgColor);

    // Decoración interior
    imagestring($img, 5, 200, 140, $item['label'], $white);
    imagestring($img, 3, 170, 170, $item['sub'], $accent);

    // Barra inferior
    imagefilledrectangle($img, 40, 290, $w - 40, 370, $white);
    imagestring($img, 4, 60, 315, 'Calidad Garantizada - TecNM Tuxtla', $dark);
    imagestring($img, 2, 60, 340, 'Foto almacenada en disco public (storage/app/public/productos)', imagecolorallocate($img, 120, 130, 150));

    $filePath = $dir . '/' . $item['name'];
    imagepng($img, $filePath);
    imagedestroy($img);

    echo "Creado: {$filePath} (" . filesize($filePath) . " bytes)\n";
}
