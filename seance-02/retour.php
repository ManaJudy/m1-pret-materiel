<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Cette adresse accepte seulement la méthode POST.');
}

$id = filter_input(INPUT_POST, 'pret', FILTER_VALIDATE_INT);

$pdo = connecter();
$requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ?');
$requete->execute([$id]);
$equipementId = $requete->fetchColumn();

if ($equipementId === false) {
    http_response_code(404);
    exit('Prêt introuvable.');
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
    $liberation->execute([$equipementId]);
}

$pdo->commit();

header('Location: detail.php?id=' . (int) $equipementId . ($enregistre ? '&ok=retour' : ''));
exit;
