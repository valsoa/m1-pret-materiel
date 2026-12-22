<?php
require __DIR__ . '/inc/db.php';

// Affiche une date AAAA-MM-JJ au format JJ/MM/AAAA
function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

// L'identifiant doit être un entier positif, sinon $id vaut false ou null
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$equipement = false;
$prets = [];

if ($id) {
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch(); // false si l'équipement n'existe pas
}

if ($equipement) {
    // Historique des prêts, le plus récent en premier
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
} else {
    // À envoyer avant tout affichage HTML
    http_response_code(404);
}

// Couleur de la pastille
$couleurs = [
    'Disponible' => 'bg-success',
    'Prêté'      => 'bg-warning text-dark',
    'En panne'   => 'bg-danger',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail équipement | Prêt de matériel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<body>

  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">

        <a class="navbar-brand" href="index.php">Prêt de matériel</a>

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
              <a class="nav-link active" href="liste.php" aria-current="page">Équipements</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
            </li>
          </ul>
        </div>

      </div>
    </nav>
  </header>

  <main class="container my-4">

    <p>
      <a href="liste.php" class="text-decoration-none">
        ← Retour à la liste
      </a>
    </p>

    <?php if (!$equipement): ?>

      <h1 class="h2">Équipement introuvable</h1>
      <div class="alert alert-danger" role="alert">
        Cet équipement n'existe pas ou l'identifiant n'est pas valide.
      </div>

    <?php else: ?>

      <div class="card mb-4">
        <div class="card-body">

          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h1 class="h2 card-title mb-0">
              <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            </h1>

            <span class="badge <?= $couleurs[$equipement['etat']] ?? 'bg-secondary' ?>"><?= e($equipement['etat']) ?></span>
          </div>

          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-3">
              Emprunter
            </a>
          <?php endif; ?>

        </div>
      </div>

      <h2 class="h3 mb-3">Historique des prêts</h2>

      <?php if (empty($prets)): ?>
        <p class="text-muted">Aucun prêt enregistré pour cet équipement.</p>
      <?php else: ?>
        <ul class="list-group">
          <?php foreach ($prets as $pret): ?>
            <li class="list-group-item">
              <?= e($pret['emprunteur']) ?> · sorti le <?= e(dateFr($pret['date_sortie'])) ?>,
              retour prévu le <?= e(dateFr($pret['date_retour_prevue'])) ?>
              <?php if ($pret['date_retour_effective'] !== null): ?>
                · rendu le <?= e(dateFr($pret['date_retour_effective'])) ?>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

    <?php endif; ?>

  </main>

  <footer class="text-center text-muted border-top py-3 mt-5">
    <p>© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>