<?php
// Chemin demandé, sans paramètres ni barre finale : '/equipements/?q=cam' donne '/equipements'
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Envoie le code HTTP et le message, puis arrête le script
function erreur(int $code, string $message): never
{
    http_response_code($code);
    echo $message;
    exit;
}
