<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';

// La valeur cherchée est envoyée à part : elle ne peut pas modifier la requête
$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$requete->execute(["%$q%"]);
$equipements = $requete->fetchAll();

$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="mb-4">Équipements</h1>
    <form class="row g-2 mb-4" action="liste.php" method="get" role="search">
      <div class="col-sm-8 col-md-5">
        <label class="visually-hidden" for="q">Rechercher une désignation</label>
        <input class="form-control" type="search" id="q" name="q" placeholder="Désignation" value="<?= e($q) ?>">
      </div>
      <div class="col-auto">
        <button class="btn btn-primary" type="submit">Rechercher</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th scope="col">Référence</th><th scope="col">Désignation</th><th scope="col">État</th><th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge text-bg-<?= $couleurs[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$equipements): ?>
            <tr>
              <td colspan="4">Aucun équipement</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
