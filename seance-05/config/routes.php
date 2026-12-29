<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;
use flight\net\Route;

// @id:[0-9]+ capture un nombre, transmis comme texte à la méthode du contrôleur
Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('GET /prets/retards', [PretController::class, 'retards']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

// Aucune route ne correspond au chemin
Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

// Le chemin existe, mais pas pour cette méthode
Flight::map('methodNotFound', function (Route $route): void {
    Flight::response()->header('Allow', implode(', ', $route->methods));
    erreur(405, 'Méthode non autorisée pour cette adresse.');
});
