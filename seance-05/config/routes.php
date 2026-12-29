<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

// @id:[0-9]+ capture un nombre, transmis comme texte à la méthode du contrôleur
Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
