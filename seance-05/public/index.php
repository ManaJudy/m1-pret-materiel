<?php
// Point d'entrée unique : toutes les requêtes passent par ce fichier
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
