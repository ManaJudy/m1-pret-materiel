<?php
// Transforme une route en expression régulière :
// '/equipements/{id}' donne '#^/equipements/(?<id>\d+)$#'
// Les routes ne contiennent que des lettres et des barres : rien d'autre n'est à protéger.
function motif(string $route): string
{
    return '#^' . preg_replace('#\{(\w+)\}#', '(?<$1>\d+)', $route) . '$#';
}

// Appelle l'action de la première route qui correspond à la méthode et au chemin
function repartir(string $methode, string $chemin, array $routes): void
{
    $methodes_acceptees = [];

    foreach ($routes as [$methode_route, $route, $action]) {
        if (preg_match(motif($route), $chemin, $trouve) !== 1) {
            continue;
        }
        $methodes_acceptees[] = $methode_route;

        if ($methode_route !== $methode) {
            continue;
        }

        // preg_match range chaque capture sous son nom et sous un numéro : on garde les noms.
        // ['id' => 3] devient alors l'appel action_detail(id: 3).
        $parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);
        $action(...array_map('intval', $parametres));
        return;
    }

    // Le chemin existe, mais pas pour cette méthode
    if ($methodes_acceptees) {
        header('Allow: ' . implode(', ', $methodes_acceptees));
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
