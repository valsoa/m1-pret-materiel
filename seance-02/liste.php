<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();


$q = trim($_GET['q'] ?? '');

// Requête préparée : $q est envoyé séparément du code SQL
$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$requete->execute(['%' . $q . '%']);
$equipements = $requete->fetchAll();

// Couleur de la pastille  
$couleurs = [
    'Disponible' => 'bg-success',
    'Prêté'      => 'bg-warning text-dark',
    'En panne'   => 'bg-danger',
];

// Variables utilisées par inc/header.php
$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">

    <h1 class="h2">Équipements</h1>

    <form method="get" action="liste.php" class="row g-2 my-3">
      <div class="col-auto">
        <label for="q" class="visually-hidden">Désignation</label>
        <input type="search" id="q" name="q" class="form-control" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
      </div>
    </form>

    <div class="table-responsive">
    <table class="table table-striped table-hover">

      <thead>
        <tr>
          <th>Référence</th>
          <th>Désignation</th>
          <th>État</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        <?php if (empty($equipements)): ?>
          <tr>
            <td colspan="4" class="text-center text-muted">Aucun équipement</td>
          </tr>
        <?php endif; ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge <?= $couleurs[$eq['etat']] ?? 'bg-secondary' ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>

    </table>
    </div>

  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
