<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

echo 'Base créée : ' . count(Equipement::tous()) . " équipements\n";
