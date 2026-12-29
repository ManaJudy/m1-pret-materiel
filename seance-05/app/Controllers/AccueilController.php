<?php
namespace App\Controllers;

class AccueilController
{
    public function index(): void
    {
        afficher('accueil', [], 'Accueil');
    }
}
