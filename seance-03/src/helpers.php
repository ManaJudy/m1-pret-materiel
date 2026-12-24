<?php
// Chemin demandé, sans paramètres ni barre finale : '/equipements/?q=cam' donne '/equipements'
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
