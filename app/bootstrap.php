<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/../vendor/autoload.php';

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

$loader = new FilesystemLoader(__DIR__ . '/../views');
$twig = new Environment($loader, [
    'cache' => __DIR__ . '/../cache', // usa false en desarrollo
    'debug' => true
]);

function view($template, $data = []) {
    global $twig;
    echo $twig->render($template . '.twig', $data);
}
?>