<?php

require __DIR__ . '/../vendor/autoload.php';

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

$loader = new FilesystemLoader(__DIR__ . '/../views');
$twig = new Environment($loader, ['cache' => false, 'debug' => true]);

function view($template, $data = []) {
    global $twig;
    echo $twig->render($template . '.twig', $data);
}

?>