<?php
// Chemin demandé, sans paramètres ni barre finale : '/equipements/?q=cam' donne '/equipements'
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Construit une adresse : url('/equipements', ['q' => 'cam']) donne '/equipements?q=cam'
function url(string $chemin, array $parametres = []): string
{
    return $chemin . ($parametres ? '?' . http_build_query($parametres) : '');
}

// Lit un texte dans $_GET ou $_POST ; un champ absent ou un tableau donne ''
function texte_recu(array $source, string $nom): string
{
    $valeur = $source[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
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

// Affiche un gabarit dans la mise en page commune
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    // Chaque clé devient une variable ; EXTR_SKIP protège $gabarit et $titre
    extract($donnees, EXTR_SKIP);

    // L'affichage du gabarit est mis en mémoire au lieu d'être envoyé
    ob_start();
    require RACINE . "/templates/$gabarit.php";
    $contenu = ob_get_clean();

    require RACINE . '/templates/layout.php';
}

function rediriger(string $adresse): never
{
    header('Location: ' . $adresse);
    exit;
}

// Affiche la page d'erreur avec le bon code HTTP, puis arrête le script
function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}
