<?php
// Tests des modèles sans navigateur : php tests/modeles.php
// DB_FILE est défini avant la configuration : la vraie base n'est jamais touchée.
define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret'));

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$total = 0;
$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $total, $echecs;

    $total++;
    if (!$condition) {
        $echecs++;
    }
    echo $condition ? 'OK     ' : 'ÉCHEC  ', $message, "\n";
}

// Données de schema.sql : 1 et 3 disponibles, 2 prêté (prêt n° 3), 4 en panne
$valide = [
    'emprunteur' => 'Naina',
    'email' => 'naina@example.com',
    'equipement' => '1',
    'date_sortie' => '2026-12-01',
    'date_retour_prevue' => '2026-12-05',
    'remarques' => '',
];

try {
    Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

    // Lecture des équipements
    verifier(
        array_column(Equipement::tous(), 'reference') === ['CA-007', 'PC-014', 'RP-003', 'VP-001'],
        'tous() renvoie les 4 équipements triés par référence'
    );
    verifier(array_column(Equipement::tous('portable'), 'id') === [2], "tous('portable') renvoie seulement l'ordinateur");
    verifier(Equipement::tous("' OR 1=1 --") === [], 'tous() ne se laisse pas tromper par une injection SQL');
    verifier(Equipement::trouver(1)['reference'] === 'VP-001', 'trouver(1) renvoie le vidéoprojecteur');
    verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');
    verifier(array_column(Equipement::disponibles(), 'id') === [3, 1], 'disponibles() renvoie les équipements 3 et 1');
    verifier(
        Equipement::decompte() == ['Disponible' => 2, 'Prêté' => 1, 'En panne' => 1],
        'decompte() compte les équipements par état'
    );

    // Validation : une seule erreur à la fois
    verifier(Pret::valider($valide) === [], 'valider() accepte un prêt correct');
    verifier(
        Pret::valider(['email' => 'naina'] + $valide) === ["L'adresse e-mail n'est pas valide."],
        'valider() refuse un e-mail invalide'
    );
    verifier(
        Pret::valider(['equipement' => '2'] + $valide) === ['Choisissez un équipement disponible.'],
        'valider() refuse un équipement déjà prêté'
    );
    verifier(count(Pret::valider(['equipement' => '1abc'] + $valide)) === 1, "valider() refuse l'équipement « 1abc »");
    verifier(
        count(Pret::valider(['date_retour_prevue' => '2026-11-30'] + $valide)) === 1,
        'valider() refuse un retour avant la sortie'
    );
    verifier(
        count(Pret::valider(['date_sortie' => '2026-02-31'] + $valide)) === 1,
        "valider() refuse une date qui n'existe pas"
    );
    verifier(
        Pret::valider(['date_retour_prevue' => '2026-12-15'] + $valide) === [],
        'valider() accepte un prêt de 14 jours'
    );
    verifier(
        Pret::valider(['date_retour_prevue' => '2026-12-16'] + $valide) === ['Un prêt ne peut pas dépasser 14 jours.'],
        'valider() refuse un prêt de 15 jours'
    );

    // Retards : le prêt n° 3 devait être rendu le 2026-12-20
    $retards = Pret::enRetard('2026-12-30');
    verifier(
        array_column($retards, 'id') === [3] && $retards[0]['jours_retard'] === 10,
        "enRetard() renvoie le prêt n° 3 avec 10 jours de retard"
    );
    verifier(Pret::enRetard('2026-12-20') === [], "enRetard() ignore un prêt à rendre le jour même");

    // Enregistrement
    verifier(Pret::enregistrer($valide), 'enregistrer() réussit sur un équipement disponible');
    verifier(Equipement::trouver(1)['etat'] === 'Prêté', "enregistrer() passe l'équipement à « Prêté »");
    $prets = count(Pret::deEquipement(1));
    verifier(
        !Pret::enregistrer($valide) && count(Pret::deEquipement(1)) === $prets,
        "enregistrer() renvoie false et n'ajoute rien si l'équipement vient d'être pris"
    );

    // Retour
    verifier(Pret::rendre(3), 'rendre(3) réussit sur un prêt en cours');
    verifier(Equipement::estDisponible(2), "rendre(3) remet l'équipement à « Disponible »");
    verifier(Pret::trouver(3)['date_retour_effective'] === date('Y-m-d'), 'rendre(3) note la date du jour');
    verifier(!in_array(3, array_column(Pret::enRetard('2026-12-30'), 'id')), 'enRetard() ignore un prêt rendu');
    verifier(!Pret::rendre(3), 'rendre(3) une deuxième fois renvoie false');
    verifier(!Pret::rendre(999), 'rendre(999) renvoie false');
} finally {
    Database::fermer();
    unlink(DB_FILE);
}

echo "\n", $total - $echecs, " vérifications réussies sur $total\n";
exit($echecs === 0 ? 0 : 1);
