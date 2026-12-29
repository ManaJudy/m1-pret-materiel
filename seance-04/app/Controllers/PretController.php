<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    private const CHAMPS = ['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour_prevue', 'remarques'];

    public function formulaire(): void
    {
        $saisie = array_fill_keys(self::CHAMPS, '');
        $saisie['equipement'] = $this->requete->get('equipement');
        $this->afficherFormulaire($saisie);
    }

    public function enregistrer(): void
    {
        $saisie = [];
        foreach (self::CHAMPS as $champ) {
            $saisie[$champ] = $this->requete->post($champ);
        }

        $erreurs = Pret::valider($saisie);
        if (!$erreurs && !Pret::enregistrer($saisie)) {
            $erreurs = ["Cet équipement vient d'être prêté à quelqu'un d'autre."];
        }
        if ($erreurs) {
            $this->afficherFormulaire($saisie, $erreurs);
            return;
        }

        $this->rediriger(url('/equipements/' . (int) $saisie['equipement'], ['ok' => '1']));
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if (!$pret) {
            $this->erreur(404, 'Aucun prêt ne correspond à cette adresse.');
        }

        // Un prêt déjà rendu n'est pas modifié : un double clic ne change rien
        $parametres = Pret::rendre($id) ? ['ok' => 'retour'] : [];
        $this->rediriger(url('/equipements/' . $pret['equipement_id'], $parametres));
    }

    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    // Affiche le formulaire, vide ou avec les valeurs saisies et les erreurs
    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        $this->vue(
            'formulaire',
            ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => Equipement::disponibles()],
            'Nouveau prêt'
        );
    }
}
