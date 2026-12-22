<?php
require __DIR__ . '/inc/db.php';

// Affiche un message d'erreur avec le bon code HTTP, puis arrête le script
function refuser(int $code, string $message): never
{
    http_response_code($code);
    $titre = 'Retour refusé';
    $pageActive = 'historique';
    require __DIR__ . '/inc/header.php';
    echo '<main class="container my-4">';
    echo '<div class="alert alert-danger" role="alert">' . e($message) . '</div>';
    echo '<a href="historique.php">← Retour à l\'historique</a>';
    echo '</main>';
    require __DIR__ . '/inc/footer.php';
    exit;
}

// 1. Refuser tout ce qui n'est pas une requête POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    refuser(405, 'Un retour doit être enregistré avec le bouton de l\'historique.');
}

// 2. Récupérer l'identifiant du prêt : un entier positif
$id = filter_input(INPUT_POST, 'pret', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    refuser(400, 'L\'identifiant du prêt n\'est pas valide.');
}

$pdo = connecter();

// 3. Les deux modifications réussissent ensemble, ou aucune
$pdo->beginTransaction();
try {
    // La condition IS NULL vérifie que le prêt est encore en cours
    $requete = $pdo->prepare(
        "UPDATE prets SET date_retour_effective = date('now', 'localtime')
         WHERE id = ? AND date_retour_effective IS NULL"
    );
    $requete->execute([$id]);
    $enregistre = $requete->rowCount() === 1;

    if ($enregistre) {
        $requete = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ?');
        $requete->execute([$id]);
        $equipementId = (int) $requete->fetchColumn();

        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $requete->execute([$equipementId]);
    }

    $pdo->commit();
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $exception;
}

if (!$enregistre) {
    refuser(409, 'Ce prêt n\'existe pas ou son retour est déjà enregistré.');
}

// 4. Rediriger vers la page de l'équipement après un enregistrement réussi
header('Location: detail.php?id=' . $equipementId);
exit;
