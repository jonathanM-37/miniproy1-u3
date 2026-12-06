<?php
// Genera un PNG de ticket demo válido usando GD
$w = 400;
$h = 300;

$out = __DIR__ . '/../storage/app/private/tickets/ticket_demo.png';

if (!function_exists('imagecreatetruecolor')) {
    echo "GD no disponible\n";
    exit(1);
}

$img   = imagecreatetruecolor($w, $h);
$blanco = imagecolorallocate($img, 255, 255, 255);
$negro  = imagecolorallocate($img, 30,  30,  30);
$azul   = imagecolorallocate($img, 30, 100, 200);
$gris   = imagecolorallocate($img, 180, 180, 180);

// Fondo blanco
imagefilledrectangle($img, 0, 0, $w-1, $h-1, $blanco);

// Cabecera azul
imagefilledrectangle($img, 0, 0, $w-1, 55, $azul);
imagestring($img, 5, 95, 10, 'TICKET DE COMPRA',  $blanco);
imagestring($img, 3, 115, 32, 'Tienda Online S.A.', $blanco);

// Separador
imagefilledrectangle($img, 20, 65, $w-20, 66, $gris);

// Contenido
imagestring($img, 4, 20, 78,  'Producto : Laptop Gamer Pro',  $negro);
imagestring($img, 4, 20, 100, 'Cantidad : 1 unidad',          $negro);
imagestring($img, 4, 20, 122, 'Total    : $1,500.00',         $negro);
imagestring($img, 4, 20, 144, 'Estado   : Pendiente',         $negro);
imagestring($img, 4, 20, 166, 'Fecha    : 2026-11-16',        $negro);
imagestring($img, 4, 20, 188, 'Comprador: Maria Compradora',  $negro);

// Pie
imagefilledrectangle($img, 20, 255, $w-20, 256, $gris);
imagestring($img, 2, 60, 262, 'Documento confidencial - Solo para uso interno', $gris);

ob_start();
imagepng($img);
$data = ob_get_clean();
imagedestroy($img);

file_put_contents($out, $data);
echo "PNG generado: " . strlen($data) . " bytes en $out\n";
