<?php // Reçoit : $code, $message ?>
    <h1 class="mb-4">Erreur <?= (int) $code ?></h1>
    <div class="alert alert-danger" role="alert"><?= e($message) ?></div>
    <p><a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a></p>
