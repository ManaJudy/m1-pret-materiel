<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];
$saisie = [
    'emprunteur' => '',
    'email' => '',
    'equipement' => is_string($_GET['equipement'] ?? null) ? $_GET['equipement'] : '',
    'date_sortie' => '',
    'date_retour_prevue' => '',
    'remarques' => '',
];

// Vrai si le texte est une date réelle au format AAAA-MM-JJ (refuse le 2026-02-31)
function dateValide(string $texte): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($saisie as $champ => $valeur) {
        $recu = $_POST[$champ] ?? '';
        $saisie[$champ] = is_string($recu) ? trim($recu) : '';
    }

    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortieValide = dateValide($saisie['date_sortie']);
    $retourValide = dateValide($saisie['date_retour_prevue']);
    if (!$sortieValide) {
        $erreurs[] = 'La date de sortie est manquante ou invalide.';
    }
    if (!$retourValide) {
        $erreurs[] = 'La date de retour prévue est manquante ou invalide.';
    }
    // Au format AAAA-MM-JJ, l'ordre des textes est aussi l'ordre des dates
    if ($sortieValide && $retourValide && $saisie['date_retour_prevue'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    $requete = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $requete->execute([$saisie['equipement']]);
    if ($requete->fetchColumn() !== 'Disponible') {
        $erreurs[] = 'Choisissez un équipement disponible.';
    }

    if (!$erreurs) {
        // Si une requête échoue, l'exception arrête le script et la transaction est annulée
        $pdo->beginTransaction();

        $reservation = $pdo->prepare(
            "UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'"
        );
        $reservation->execute([$saisie['equipement']]);

        if ($reservation->rowCount() === 1) {
            $ajout = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ajout->execute([
                $saisie['equipement'],
                $saisie['emprunteur'],
                $saisie['email'],
                $saisie['date_sortie'],
                $saisie['date_retour_prevue'],
                $saisie['remarques'] === '' ? null : $saisie['remarques'],
            ]);
            $pdo->commit();

            header('Location: detail.php?id=' . (int) $saisie['equipement'] . '&ok=1');
            exit;
        }

        // Aucune ligne modifiée : l'équipement a été pris depuis la vérification
        $pdo->rollBack();
        $erreurs[] = "Cet équipement vient d'être prêté à quelqu'un d'autre.";
    }
}

$disponibles = $pdo->query(
    "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
              <a class="nav-link" href="liste.php">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4 flex-grow-1">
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

    <form action="formulaire.php" method="post">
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
  </main>

  <footer class="border-top py-3 text-center text-body-secondary">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
