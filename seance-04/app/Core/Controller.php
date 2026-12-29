<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    // Affiche une vue dans la mise en page commune
    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        // Chaque clé devient une variable ; EXTR_SKIP protège $gabarit et $titre
        extract($donnees, EXTR_SKIP);

        // L'affichage de la vue est mis en mémoire au lieu d'être envoyé
        ob_start();
        require RACINE . "/app/Views/$gabarit.php";
        $contenu = ob_get_clean();

        $chemin_courant = $this->requete->chemin();
        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $adresse): never
    {
        header('Location: ' . $adresse);
        exit;
    }

    // Affiche la page d'erreur avec le bon code HTTP, puis arrête le script
    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
        exit;
    }
}
