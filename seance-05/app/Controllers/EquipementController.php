<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $q = texte(Flight::request()->query, 'q');
        afficher('liste', ['equipements' => Equipement::tous($q), 'q' => $q], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, 'Aucun équipement ne correspond à cette adresse.');
        }

        $confirmation = match (texte(Flight::request()->query, 'ok')) {
            '1' => 'Le prêt est enregistré.',
            'retour' => 'Le retour est enregistré.',
            default => null,
        };

        afficher(
            'detail',
            ['equipement' => $equipement, 'prets' => Pret::deEquipement($id), 'confirmation' => $confirmation],
            $equipement['reference'] . ' · ' . $equipement['designation']
        );
    }
}
