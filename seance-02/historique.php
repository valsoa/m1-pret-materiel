<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// Prêts en cours en premier, puis les plus récents
$prets = $pdo->query(
    'SELECT prets.*, equipements.reference, equipements.designation
     FROM prets
     JOIN equipements ON equipements.id = prets.equipement_id
     ORDER BY prets.date_retour_effective IS NOT NULL, prets.date_sortie DESC, prets.id DESC'
)->fetchAll();

// Variables utilisées par inc/header.php
$titre = 'Historique des prêts';
$pageActive = 'historique';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">

    <h1 class="h2 mb-4">Historique des prêts</h1>

    <div class="table-responsive">
    <table class="table table-striped table-hover">

      <thead>
        <tr>
          <th>Équipement</th>
          <th>Emprunteur</th>
          <th>Sortie</th>
          <th>Retour prévu</th>
          <th>Retour effectif</th>
        </tr>
      </thead>

      <tbody>
        <?php if (empty($prets)): ?>
          <tr>
            <td colspan="5" class="text-center text-muted">Aucun prêt</td>
          </tr>
        <?php endif; ?>
        <?php foreach ($prets as $pret): ?>
          <tr>
            <td><?= e($pret['reference'] . ' - ' . $pret['designation']) ?></td>
            <td><?= e($pret['emprunteur']) ?></td>
            <td><?= e(dateFr($pret['date_sortie'])) ?></td>
            <td><?= e(dateFr($pret['date_retour_prevue'])) ?></td>
            <td>
              <?php if ($pret['date_retour_effective'] === null): ?>
                <form action="retour.php" method="post">
                  <input type="hidden" name="pret" value="<?= (int) $pret['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-primary">Enregistrer le retour</button>
                </form>
              <?php else: ?>
                <?= e(dateFr($pret['date_retour_effective'])) ?>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>

    </table>
    </div>

  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
