<?php
// Fonctions utilisées par les vues ; url() sert aussi aux contrôleurs pour rediriger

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
