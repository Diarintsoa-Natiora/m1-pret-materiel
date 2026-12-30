<?php
require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
