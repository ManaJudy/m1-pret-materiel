<?php
// Mise en page commune. Reçoit de afficher() : $titre, $chemin_courant et $contenu, le HTML déjà produit par la vue.

$menu = ['/equipements' => 'Équipements', '/prets/nouveau' => 'Nouveau prêt', '/prets/retards' => 'Retards'];

// Une fiche (/equipements/3) garde « Équipements » actif
$est_actif = fn (string $chemin): bool => str_starts_with($chemin_courant . '/', $chemin . '/');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <nav class="navbar navbar-expand-md bg-primary" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('/')) ?>">
          <img src="<?= e(url('/img/logo-itu-negatif.png')) ?>" alt="ITUniversity" width="101" height="20">
          <?= e(NOM_APPLICATION) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <?php foreach ($menu as $chemin => $texte): ?>
              <li class="nav-item">
                <a class="nav-link <?= $est_actif($chemin) ? 'active' : '' ?>"
                   <?= $est_actif($chemin) ? 'aria-current="true"' : '' ?> href="<?= e(url($chemin)) ?>"><?= e($texte) ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4 flex-grow-1">
<?= $contenu ?>
  </main>

  <footer class="border-top py-3 text-center text-body-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
