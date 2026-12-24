<?php
// Une fonction par route, puis les fonctions qu'elles partagent

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = texte_recu($_GET, 'q');

    // La valeur cherchée est envoyée à part : elle ne peut pas modifier la requête
    $requete = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $requete->execute(["%$q%"]);

    vue('liste', ['equipements' => $requete->fetchAll(), 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $requete = connecter()->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, 'Aucun équipement ne correspond à cette adresse.');
    }

    $requete = connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);

    $confirmation = match (texte_recu($_GET, 'ok')) {
        '1' => 'Le prêt est enregistré.',
        'retour' => 'Le retour est enregistré.',
        default => null,
    };

    vue(
        'detail',
        ['equipement' => $equipement, 'prets' => $requete->fetchAll(), 'confirmation' => $confirmation],
        $equipement['reference'] . ' · ' . $equipement['designation']
    );
}

function action_formulaire(): void
{
    afficher_formulaire(['equipement' => texte_recu($_GET, 'equipement')]);
}

function action_enregistrer(): void
{
    $saisie = [];
    foreach (['emprunteur', 'email', 'equipement', 'date_sortie', 'date_retour_prevue', 'remarques'] as $champ) {
        $saisie[$champ] = texte_recu($_POST, $champ);
    }

    $erreurs = valider_pret($saisie);
    if ($erreurs) {
        afficher_formulaire($saisie, $erreurs);
        return;
    }

    // Si une requête échoue, l'exception arrête le script et la transaction est annulée
    $pdo = connecter();
    $pdo->beginTransaction();

    $reservation = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
    $reservation->execute([$saisie['equipement']]);

    // Aucune ligne modifiée : l'équipement a été pris depuis la vérification
    if ($reservation->rowCount() !== 1) {
        $pdo->rollBack();
        afficher_formulaire($saisie, ["Cet équipement vient d'être prêté à quelqu'un d'autre."]);
        return;
    }

    $ajout = $pdo->prepare(
        'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $ajout->execute([
        $saisie['equipement'],
        $saisie['emprunteur'],
        $saisie['email'],
        $saisie['date_sortie'],
        $saisie['date_retour_prevue'],
        $saisie['remarques'] === '' ? null : $saisie['remarques'],
    ]);
    $pdo->commit();

    rediriger(url('/equipements/' . (int) $saisie['equipement'], ['ok' => '1']));
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ?');
    $requete->execute([$id]);
    $equipement_id = $requete->fetchColumn();

    if ($equipement_id === false) {
        erreur(404, 'Aucun prêt ne correspond à cette adresse.');
    }

    // Si une requête échoue, l'exception arrête le script et la transaction est annulée
    $pdo->beginTransaction();

    // Un prêt déjà rendu n'est pas modifié : un double clic ne change rien
    $retour = $pdo->prepare(
        'UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL'
    );
    $retour->execute([date('Y-m-d'), $id]);
    $enregistre = $retour->rowCount() === 1;

    if ($enregistre) {
        $liberation = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $liberation->execute([$equipement_id]);
    }

    $pdo->commit();

    rediriger(url("/equipements/$equipement_id", $enregistre ? ['ok' => 'retour'] : []));
}

// Affiche le formulaire, vide ou avec les valeurs saisies et les erreurs
function afficher_formulaire(array $saisie, array $erreurs = []): void
{
    $vide = [
        'emprunteur' => '',
        'email' => '',
        'equipement' => '',
        'date_sortie' => '',
        'date_retour_prevue' => '',
        'remarques' => '',
    ];

    vue(
        'formulaire',
        ['saisie' => $saisie + $vide, 'erreurs' => $erreurs, 'disponibles' => equipements_disponibles()],
        'Nouveau prêt'
    );
}

function equipements_disponibles(): array
{
    return connecter()->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();
}

// Renvoie la liste des erreurs, vide si le prêt est valide
function valider_pret(array $saisie): array
{
    $erreurs = [];

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortie_valide = date_valide($saisie['date_sortie']);
    $retour_valide = date_valide($saisie['date_retour_prevue']);
    if (!$sortie_valide) {
        $erreurs[] = 'La date de sortie est manquante ou invalide.';
    }
    if (!$retour_valide) {
        $erreurs[] = 'La date de retour prévue est manquante ou invalide.';
    }
    // Au format AAAA-MM-JJ, l'ordre des textes est aussi l'ordre des dates
    if ($sortie_valide && $retour_valide && $saisie['date_retour_prevue'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    $requete = connecter()->prepare('SELECT etat FROM equipements WHERE id = ?');
    $requete->execute([$saisie['equipement']]);
    if ($requete->fetchColumn() !== 'Disponible') {
        $erreurs[] = 'Choisissez un équipement disponible.';
    }

    return $erreurs;
}

// Vrai si le texte est une date réelle au format AAAA-MM-JJ (refuse le 2026-02-31)
function date_valide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}
