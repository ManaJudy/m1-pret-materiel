<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            return Database::connexion()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        }

        // La valeur cherchée est envoyée à part : elle ne peut pas modifier la requête
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference'
        );
        $stmt->execute([':recherche' => "%$recherche%"]);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        return Database::connexion()->query(
            "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
        )->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $equipement = self::trouver($id);
        return $equipement !== false && $equipement['etat'] === 'Disponible';
    }

    // ['Disponible' => 2, 'Prêté' => 1] ; un état sans équipement n'y figure pas
    public static function decompte(): array
    {
        return Database::connexion()->query(
            'SELECT etat, COUNT(*) FROM equipements GROUP BY etat'
        )->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // Passe l'équipement à « Prêté ». La condition sur l'état fait que, si deux personnes
    // valident presque en même temps, une seule reçoit true.
    public static function reserver(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public static function liberer(int $id): void
    {
        $stmt = Database::connexion()->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}
