<?php
require __DIR__ . '/app/bootstrap.php';

view('home', [
    'title' => 'Página de inicio',
    'mensaje' => 'Bienvenido a mi sitio con Twig'
]);
