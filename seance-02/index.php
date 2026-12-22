<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$pageActive = '';
require __DIR__ . '/inc/header.php';
?>
    <h1 class="mb-4">Prêt de matériel</h1>
    <p class="lead">Consultez les équipements de l'université et enregistrez un prêt.</p>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-primary" href="liste.php">Voir les équipements</a>
      <a class="btn btn-outline-primary" href="formulaire.php">Nouveau prêt</a>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>
