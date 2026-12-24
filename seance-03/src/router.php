<?php
// Appelle l'action de la première route qui correspond à la méthode et au chemin
function repartir(string $methode, string $chemin, array $routes): void
{
    $methodes_acceptees = [];

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $methodes_acceptees[] = $methode_route;

        if ($methode_route !== $methode) {
            continue;
        }

        // $trouve[0] contient tout le chemin : on ne garde que les parties capturées
        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    // Le chemin existe, mais pas pour cette méthode
    if ($methodes_acceptees) {
        header('Allow: ' . implode(', ', $methodes_acceptees));
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
