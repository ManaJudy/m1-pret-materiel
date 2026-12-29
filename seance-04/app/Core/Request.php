<?php
namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    // Chemin demandé, sans paramètres ni barre finale : '/equipements/?q=cam' donne '/equipements'
    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        return $chemin === '/' ? '/' : rtrim($chemin, '/');
    }

    public function get(string $cle): string
    {
        return $this->texte($_GET, $cle);
    }

    public function post(string $cle): string
    {
        return $this->texte($_POST, $cle);
    }

    // Un champ absent ou un tableau donne ''
    private function texte(array $source, string $cle): string
    {
        $valeur = $source[$cle] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }
}
