<?php // Reçoit : $prets, avec pour chacun l'équipement et jours_retard ?>
    <h1 class="mb-4">Prêts en retard</h1>
    <?php if (!$prets): ?>
      <p>Aucun prêt en retard.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead>
            <tr>
              <th scope="col">Équipement</th><th scope="col">Emprunteur</th><th scope="col">Retour prévu</th><th scope="col">Retard</th><th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($prets as $pret): ?>
              <tr>
                <td><?= e($pret['reference']) ?> · <?= e($pret['designation']) ?></td>
                <td><?= e($pret['emprunteur']) ?><br><a href="mailto:<?= e($pret['email']) ?>"><?= e($pret['email']) ?></a></td>
                <td><?= e(date_fr($pret['date_retour_prevue'])) ?></td>
                <td><span class="badge text-bg-danger"><?= $pret['jours_retard'] ?> jour<?= $pret['jours_retard'] > 1 ? 's' : '' ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . $pret['equipement_id'])) ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
