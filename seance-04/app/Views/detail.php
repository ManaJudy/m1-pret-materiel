<?php // Reçoit : $equipement, $prets, $confirmation (texte ou null) ?>
    <p><a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a></p>

    <?php if ($confirmation !== null): ?>
      <div class="alert alert-success" role="status"><?= e($confirmation) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <h1 class="h3 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
          <span class="badge text-bg-<?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a class="btn btn-primary" href="<?= e(url('/prets/nouveau', ['equipement' => $equipement['id']])) ?>">Emprunter</a>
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
            <?= e($pret['emprunteur']) ?> · <?= e(date_fr($pret['date_sortie'])) ?> → <?= e(date_fr($pret['date_retour_prevue'])) ?> ·
            <?php if ($pret['date_retour_effective'] !== null): ?>
              rendu le <?= e(date_fr($pret['date_retour_effective'])) ?>
            <?php else: ?>
              <strong>en cours</strong>
              <form class="d-inline" action="<?= e(url('/prets/' . $pret['id'] . '/retour')) ?>" method="post">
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
