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

// Exception non attrapée : le détail va dans le journal, jamais dans la page
Flight::map('error', function (Throwable $exception): void {
    $requete = Flight::request();
    $detail = date('[Y-m-d H:i:s] ') . "$requete->method $requete->url\n$exception\n\n";
    // Si data/ n'existe pas, le détail va dans le journal de PHP (le terminal avec php -S)
    @error_log($detail, 3, JOURNAL_ERREURS) || error_log($detail);

    try {
        erreur(500, 'Une erreur est survenue. Réessayez plus tard.');
    } catch (Throwable) {
        // La panne vient de la mise en page elle-même
        effacer_affichage();
        Flight::halt(500, 'Une erreur est survenue. Réessayez plus tard.');
    }
});
