    <h1 class="mb-4"><?= e(NOM_APPLICATION) ?></h1>
    <p class="lead">Consultez les équipements de l'université et enregistrez un prêt.</p>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-primary" href="<?= e(url('/equipements')) ?>">Voir les équipements</a>
      <a class="btn btn-outline-primary" href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
    </div>
