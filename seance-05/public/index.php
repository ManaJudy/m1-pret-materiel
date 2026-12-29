<?php
// Point d'entrée unique : toutes les requêtes passent par ce fichier
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');
// /EQUIPEMENTS n'est pas /equipements
Flight::set('flight.case_sensitive', true);
// Sinon un simple lien avec ?_method=POST pourrait modifier la base
Flight::set('flight.allow_method_override', false);

require RACINE . '/config/routes.php';

Flight::start();
