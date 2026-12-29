<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour_prevue', 'remarques'];

    public function formulaire(): void
    {
        $saisie = array_fill_keys(self::CHAMPS, '');
        $saisie['equipement'] = texte(Flight::request()->query, 'equipement');
        $this->afficherFormulaire($saisie);
    }

    public function enregistrer(): void
    {
        $saisie = [];
        foreach (self::CHAMPS as $champ) {
            $saisie[$champ] = texte(Flight::request()->data, $champ);
        }

        $erreurs = Pret::valider($saisie);
        if (!$erreurs && !Pret::enregistrer($saisie)) {
            $erreurs = ["Cet équipement vient d'être prêté à quelqu'un d'autre."];
        }
        if ($erreurs) {
            $this->afficherFormulaire($saisie, $erreurs);
            return;
        }

        Flight::redirect(url('/equipements/' . (int) $saisie['equipement'], ['ok' => '1']));
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if (!$pret) {
            erreur(404, 'Aucun prêt ne correspond à cette adresse.');
        }

        // Un prêt déjà rendu n'est pas modifié : un double clic ne change rien
        $parametres = Pret::rendre($id) ? ['ok' => 'retour'] : [];
        Flight::redirect(url('/equipements/' . $pret['equipement_id'], $parametres));
    }

    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    // Affiche le formulaire, vide ou avec les valeurs saisies et les erreurs
    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        afficher(
            'formulaire',
            ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => Equipement::disponibles()],
            'Nouveau prêt'
        );
    }
}
