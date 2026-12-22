<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Équipements | Prêt de matériel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
              <a class="nav-link active" href="liste.php" aria-current="page">
                Équipements
              </a>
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

    <h1 class="h2">Équipements</h1>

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

        <tr>
          <td>VP-001</td>
          <td>Vidéoprojecteur</td>
          <td><span class="badge bg-success">Disponible</span></td>
          <td>
            <a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a>
          </td>
        </tr>

        <tr>
          <td>PC-002</td>
          <td>Ordinateur portable</td>
          <td><span class="badge bg-danger">En panne</span></td>
          <td>
            <a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a>
          </td>
        </tr>

        <tr>
          <td>IM-003</td>
          <td>Imprimante</td>
          <td><span class="badge bg-warning text-dark">Prêté</span></td>
          <td>
            <a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a>
          </td>
        </tr>

        <tr>
          <td>PR-004</td>
          <td>Projecteur portable</td>
          <td><span class="badge bg-success">Disponible</span></td>
          <td>
            <a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a>
          </td>
        </tr>

      </tbody>

    </table>
    </div>

  </main>

  <footer class="text-center text-muted border-top py-3 mt-5">
    <p>© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>