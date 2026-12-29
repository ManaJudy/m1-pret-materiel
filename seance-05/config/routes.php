<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

// Méthode, chemin, méthode de contrôleur à appeler. {id} capture un nombre entier,
// transmis au paramètre du même nom ($id).
return [
    ['GET',  '/',                    [AccueilController::class, 'index']],
    ['GET',  '/equipements',         [EquipementController::class, 'liste']],
    ['GET',  '/equipements/{id}',    [EquipementController::class, 'detail']],
    ['GET',  '/prets/nouveau',       [PretController::class, 'formulaire']],
    ['POST', '/prets/nouveau',       [PretController::class, 'enregistrer']],
    ['GET',  '/prets/retards',       [PretController::class, 'retards']],
    ['POST', '/prets/{id}/retour',   [PretController::class, 'retour']],
];
