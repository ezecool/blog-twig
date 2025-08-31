<?php
require __DIR__ . '/app/bootstrap.php';

$nombre = $_POST['nombre'] ?? '';
$mensaje = $_POST['mensaje'] ?? '';

view('contacto', [
    'title' => 'Formulario de Contacto',
    'nombre' => $nombre,
    'mensaje' => $mensaje
]);
