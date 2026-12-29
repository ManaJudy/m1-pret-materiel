<?php
use flight\util\Collection;

// --- Pour les contrôleurs ---

// Lit un champ de la requête : texte(Flight::request()->query, 'q').
// Un champ absent ou un tableau (?q[]=x) donne ''
function texte(Collection $source, string $cle): string
{
    $valeur = $source[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Affiche une vue dans la mise en page commune
function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    // Avec un troisième argument, la vue n'est pas affichée : son HTML est gardé dans $contenu
    Flight::render($gabarit, $donnees, 'contenu');

    // url contient aussi les paramètres : '/equipements/?q=cam' donne '/equipements'
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    $chemin_courant = $chemin === '/' ? '/' : rtrim($chemin, '/');
    Flight::render('layout', ['titre' => $titre, 'chemin_courant' => $chemin_courant]);
}

// Efface ce qui était prêt à être envoyé : une page d'erreur doit être seule
function effacer_affichage(): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
}

// Affiche la page d'erreur avec le bon code HTTP, puis arrête le script
function erreur(int $code, string $message): never
{
    effacer_affichage();
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    Flight::halt($code, ob_get_clean());
}

// --- Pour les vues ; url() sert aussi aux contrôleurs pour rediriger ---

// Construit une adresse : url('/equipements', ['q' => 'cam']) donne '/equipements?q=cam'
function url(string $chemin, array $parametres = []): string
{
    return $chemin . ($parametres ? '?' . http_build_query($parametres) : '');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Couleur Bootstrap de la pastille d'un état
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'success',
        'Prêté' => 'warning',
        'En panne' => 'danger',
        default => 'secondary',
    };
}

// 2026-11-12 devient 12/11/2026
function date_fr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}
