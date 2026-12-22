<?php
require __DIR__ . '/inc/db.php';

// Vérifie qu'un texte est une vraie date au format AAAA-MM-JJ
function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$pdo = connecter();
$erreurs = [];

// Valeurs affichées dans le formulaire (vides au premier affichage)
$valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

// Présélection avec formulaire.php?equipement=3
if (is_string($_GET['equipement'] ?? null)) {
    $valeurs['equipement'] = $_GET['equipement'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Récupérer les valeurs envoyées
    foreach ($valeurs as $champ => $valeur) {
        $envoi = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($envoi) ? trim($envoi) : '';
    }

    // 2. Valider
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortieValide = dateValide($valeurs['date_sortie']);
    $retourValide = dateValide($valeurs['date_retour']);

    if (!$sortieValide) {
        $erreurs[] = 'La date de sortie est obligatoire et doit être valide.';
    }
    if (!$retourValide) {
        $erreurs[] = 'La date de retour prévue est obligatoire et doit être valide.';
    }
    if ($sortieValide && $retourValide && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    $requete = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $requete->execute([$valeurs['equipement']]);
    if ((int) $requete->fetchColumn() === 0) {
        $erreurs[] = "Choisissez un équipement disponible.";
    }

    // 3. Enregistrer : les deux requêtes réussissent ensemble, ou aucune
    if (empty($erreurs)) {
        $pdo->beginTransaction();
        try {
            $requete = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'"
            );
            $requete->execute([$valeurs['equipement']]);

            // Aucune ligne modifiée : l'équipement vient d'être prêté à quelqu'un d'autre
            if ($requete->rowCount() === 0) {
                $pdo->rollBack();
                $erreurs[] = "Cet équipement n'est plus disponible.";
            } else {
                $requete = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $requete->execute([
                    $valeurs['equipement'],
                    $valeurs['emprunteur'],
                    $valeurs['email'],
                    $valeurs['date_sortie'],
                    $valeurs['date_retour'],
                    $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
                ]);
                $pdo->commit();

                // 4. Rediriger après un enregistrement réussi
                header('Location: detail.php?id=' . (int) $valeurs['equipement']);
                exit;
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}

// Équipements proposés dans la liste déroulante
$disponibles = $pdo->query(
    "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS personnalisé -->
  <link href="css/style.css" rel="stylesheet">
</head>

<body>

  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">

        <a class="navbar-brand" href="index.php">
          Prêt de matériel
        </a>

        <button class="navbar-toggler" type="button"
          data-bs-toggle="collapse"
          data-bs-target="#menuNavigation"
          aria-controls="menuNavigation"
          aria-expanded="false"
          aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavigation">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Accueil</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="liste.php">Équipements</a>
            </li>

            <li class="nav-item">
              <a class="nav-link active" href="formulaire.php" aria-current="page">
                Nouveau prêt
              </a>
            </li>
          </ul>
        </div>

      </div>
    </nav>
  </header>

  <main class="container my-4">

    <h1 class="h2 mb-4">Nouveau prêt</h1>

    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post" novalidate>

      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select class="form-select" id="equipement" name="equipement" required>
          <option value="">-- Choisir un équipement --</option>
          <?php foreach ($disponibles as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= (string) $eq['id'] === $valeurs['equipement'] ? 'selected' : '' ?>>
              <?= e($eq['reference'] . ' - ' . $eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">
        Enregistrer le prêt
      </button>

    </form>

  </main>

  <footer class="text-center text-muted border-top py-3 mt-5">
    <p>© 2026 ITUniversity</p>
  </footer>

  <!-- JavaScript Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>