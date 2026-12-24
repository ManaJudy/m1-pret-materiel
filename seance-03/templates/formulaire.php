<?php // Reçoit : $saisie, $erreurs, $disponibles ?>
    <h1 class="mb-4">Nouveau prêt</h1>
    <?php if ($erreurs): ?>
      <div class="alert alert-danger" role="alert">
        <p class="mb-1">Le prêt n'a pas été enregistré :</p>
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
      <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur"
               value="<?= e($saisie['emprunteur']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email"
               value="<?= e($saisie['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement" required>
          <option value="">Choisir un équipement</option>
          <?php foreach ($disponibles as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= $saisie['equipement'] === (string) $eq['id'] ? 'selected' : '' ?>>
              <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie"
                 value="<?= e($saisie['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="date_retour_prevue">Retour prévu</label>
          <input class="form-control" type="date" id="date_retour_prevue" name="date_retour_prevue"
                 value="<?= e($saisie['date_retour_prevue']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="remarques">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
      </div>

      <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>
