<?php
namespace App\Core;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    // La connexion n'est ouverte qu'au premier appel, puis elle est réutilisée
    public static function connexion(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO('sqlite:' . DB_FILE);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        }

        return self::$pdo;
    }

    // Ferme la connexion ; sous Windows, un fichier SQLite ouvert ne peut pas être supprimé
    public static function fermer(): void
    {
        self::$pdo = null;
    }
}
