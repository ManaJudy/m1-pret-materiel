<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    // Appelle la méthode de contrôleur de la première route qui correspond à la requête
    public function repartir(Request $requete): void
    {
        $methodes_acceptees = [];

        foreach ($this->routes as [$methode, $route, [$classe, $action]]) {
            if (preg_match($this->motif($route), $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $methodes_acceptees[] = $methode;

            if ($methode !== $requete->methode()) {
                continue;
            }

            // preg_match range chaque capture sous son nom et sous un numéro : on garde les noms.
            // ['id' => 3] devient alors l'appel $controleur->detail(id: 3).
            $parametres = array_filter($trouve, 'is_string', ARRAY_FILTER_USE_KEY);
            $controleur = new $classe($requete);
            $controleur->$action(...array_map('intval', $parametres));
            return;
        }

        $controleur = new Controller($requete);

        // Le chemin existe, mais pas pour cette méthode
        if ($methodes_acceptees) {
            header('Allow: ' . implode(', ', $methodes_acceptees));
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }

    // Transforme une route en expression régulière :
    // '/equipements/{id}' donne '#^/equipements/(?<id>\d+)$#'
    // Les routes ne contiennent que des lettres et des barres : rien d'autre n'est à protéger.
    private function motif(string $route): string
    {
        return '#^' . preg_replace('#\{(\w+)\}#', '(?<$1>\d+)', $route) . '$#';
    }
}
