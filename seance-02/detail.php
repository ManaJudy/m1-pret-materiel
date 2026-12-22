<?php
require __DIR__ . '/inc/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$equipement = false;
$prets = [];

if ($id) {
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();
}

if ($equipement) {
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
} else {
    http_response_code(404);
}

$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

// 2026-11-12 devient 12/11/2026
function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

$titre = $equipement ? $equipement['reference'] . ' · ' . $equipement['designation'] : 'Équipement introuvable';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>
      <h1 class="mb-4">Équipement introuvable</h1>
      <div class="alert alert-danger" role="alert">Aucun équipement ne correspond à cette adresse.</div>
    <?php else: ?>
      <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success" role="status">
          <?= $_GET['ok'] === 'retour' ? 'Le retour est enregistré.' : 'Le prêt est enregistré.' ?>
        </div>
      <?php endif; ?>

      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h1 class="h3 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
            <span class="badge text-bg-<?= $couleurs[$equipement['etat']] ?>"><?= e($equipement['etat']) ?></span>
          </div>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h2 class="h4">Historique des prêts</h2>
      <?php if (!$prets): ?>
        <p>Aucun prêt pour le moment.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($prets as $pret): ?>
            <li class="mb-2">
              <?= e($pret['emprunteur']) ?> · <?= dateFr($pret['date_sortie']) ?> → <?= dateFr($pret['date_retour_prevue']) ?> ·
              <?php if ($pret['date_retour_effective'] !== null): ?>
                rendu le <?= dateFr($pret['date_retour_effective']) ?>
              <?php else: ?>
                <strong>en cours</strong>
                <form class="d-inline" action="retour.php" method="post">
                  <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
                  <button class="btn btn-sm btn-outline-primary ms-2" type="submit">Enregistrer le retour</button>
                </form>
              <?php endif; ?>
              <?php if ($pret['remarques'] !== null): ?>
                <br><small class="text-body-secondary"><?= e($pret['remarques']) ?></small>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
