<?php
namespace App\Models;

use App\Core\Database;
use DateTime;

class Pret
{
    // Durée maximale d'un prêt, en jours
    private const DUREE_MAX = 14;

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Historique d'un équipement, du prêt le plus récent au plus ancien
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    // Prêts non rendus dont le retour était prévu avant $jour (aujourd'hui par défaut),
    // du plus ancien retard au plus récent, avec l'équipement et le nombre de jours de retard
    public static function enRetard(?string $jour = null): array
    {
        $jour ??= date('Y-m-d');
        $stmt = Database::connexion()->prepare(
            'SELECT prets.*, equipements.reference, equipements.designation
             FROM prets JOIN equipements ON equipements.id = prets.equipement_id
             WHERE date_retour_effective IS NULL AND date_retour_prevue < :jour
             ORDER BY date_retour_prevue, prets.id'
        );
        $stmt->execute([':jour' => $jour]);

        $prets = [];
        foreach ($stmt->fetchAll() as $pret) {
            $pret['jours_retard'] = (new DateTime($pret['date_retour_prevue']))->diff(new DateTime($jour))->days;
            $prets[] = $pret;
        }
        return $prets;
    }

    // Renvoie la liste des erreurs, vide si le prêt est valide
    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        $sortie_valide = self::dateValide($valeurs['date_sortie']);
        $retour_valide = self::dateValide($valeurs['date_retour_prevue']);
        if (!$sortie_valide) {
            $erreurs[] = 'La date de sortie est manquante ou invalide.';
        }
        if (!$retour_valide) {
            $erreurs[] = 'La date de retour prévue est manquante ou invalide.';
        }
        // Au format AAAA-MM-JJ, l'ordre des textes est aussi l'ordre des dates
        if ($sortie_valide && $retour_valide) {
            $limite = date('Y-m-d', strtotime($valeurs['date_sortie'] . ' +' . self::DUREE_MAX . ' days'));
            if ($valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
                $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
            } elseif ($valeurs['date_retour_prevue'] > $limite) {
                $erreurs[] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX . ' jours.';
            }
        }

        // ctype_digit : sans ce contrôle, (int) transformerait '1abc' en 1
        if (!ctype_digit($valeurs['equipement']) || !Equipement::estDisponible((int) $valeurs['equipement'])) {
            $erreurs[] = 'Choisissez un équipement disponible.';
        }

        return $erreurs;
    }

    // Renvoie false si l'équipement a été pris depuis la validation : rien n'est alors enregistré
    public static function enregistrer(array $valeurs): bool
    {
        // Si une requête échoue, l'exception arrête le script et la transaction est annulée
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        if (!Equipement::reserver((int) $valeurs['equipement'])) {
            $pdo->rollBack();
            return false;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)'
        );
        $stmt->execute([
            ':equipement' => (int) $valeurs['equipement'],
            ':emprunteur' => $valeurs['emprunteur'],
            ':email' => $valeurs['email'],
            ':sortie' => $valeurs['date_sortie'],
            ':retour' => $valeurs['date_retour_prevue'],
            ':remarques' => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
        ]);

        return $pdo->commit();
    }

    // Renvoie false si le prêt n'existe pas ou s'il est déjà rendu : rien n'est alors modifié
    public static function rendre(int $id): bool
    {
        $pret = self::trouver($id);
        if (!$pret) {
            return false;
        }

        $pdo = Database::connexion();
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = :jour WHERE id = :id AND date_retour_effective IS NULL'
        );
        $stmt->execute([':jour' => date('Y-m-d'), ':id' => $id]);

        if ($stmt->rowCount() !== 1) {
            $pdo->rollBack();
            return false;
        }

        Equipement::liberer($pret['equipement_id']);
        return $pdo->commit();
    }

    // Vrai si le texte est une date réelle au format AAAA-MM-JJ (refuse le 2026-02-31)
    private static function dateValide(string $texte): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);
        return $date !== false && $date->format('Y-m-d') === $texte;
    }
}
