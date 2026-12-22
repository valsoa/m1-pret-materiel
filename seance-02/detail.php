<?php
require __DIR__ . '/inc/db.php';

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

// Variables utilisées par inc/header.php
$titre = 'Détail équipement';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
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
              <?php else: ?>
                <form action="retour.php" method="post" class="mt-2">
                  <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-primary">Enregistrer le retour</button>
                </form>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

    <?php endif; ?>

  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
