<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');
        $this->vue('liste', ['equipements' => Equipement::tous($q), 'q' => $q], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Aucun équipement ne correspond à cette adresse.');
        }

        $confirmation = match ($this->requete->get('ok')) {
            '1' => 'Le prêt est enregistré.',
            'retour' => 'Le retour est enregistré.',
            default => null,
        };

        $this->vue(
            'detail',
            ['equipement' => $equipement, 'prets' => Pret::deEquipement($id), 'confirmation' => $confirmation],
            $equipement['reference'] . ' · ' . $equipement['designation']
        );
    }
}
