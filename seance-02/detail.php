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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $equipement ? e($equipement['reference'] . ' · ' . $equipement['designation']) : 'Équipement introuvable' ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-md bg-primary" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
          <img src="img/logo-itu-negatif.png" alt="ITUniversity" width="101" height="20">
          Prêt de matériel
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link active" aria-current="true" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4 flex-grow-1">
    <p><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>
      <h1 class="mb-4">Équipement introuvable</h1>
      <div class="alert alert-danger" role="alert">Aucun équipement ne correspond à cette adresse.</div>
    <?php else: ?>
      <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success" role="status">Le prêt est enregistré.</div>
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
              <?php endif; ?>
              <?php if ($pret['remarques'] !== null): ?>
                <br><small class="text-body-secondary"><?= e($pret['remarques']) ?></small>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <footer class="border-top py-3 text-center text-body-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
