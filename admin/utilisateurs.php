<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../connexion.php';
$page_actuelle = 'utilisateurs';

$message = '';

if (isset($_GET['supprimer'])) {
    $id_suppr = (int)$_GET['supprimer'];
    $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?")->execute([$id_suppr]);
    $message = 'Utilisateur supprimé avec succès.';
}

$utilisateurs = $pdo->query("
    SELECT u.*,
        (SELECT COUNT(*) FROM favoris f WHERE f.utilisateur_id = u.id) as nb_favoris,
        (SELECT COUNT(*) FROM historique h WHERE h.utilisateur_id = u.id) as nb_visites,
        (SELECT COUNT(*) FROM quiz_scores q WHERE q.utilisateur_id = u.id) as nb_quiz
    FROM utilisateurs u
    ORDER BY u.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <nav class="admin-nav">
        <div class="admin-nav-brand">
            <img src="../assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
            <span>Admin — Burkina Faso</span>
        </div>
    </nav>

    <div class="admin-layout">
        <?php include 'sidebar.php'; ?>
        <main class="admin-main">
            <h1 class="admin-title">Gestion des utilisateurs (<?= count($utilisateurs) ?>)</h1>
  
        <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="admin-section">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th><th>Nom</th><th>Email</th><th>Inscrit le</th>
                        <th>Favoris</th><th>Régions visitées</th><th>Quiz joués</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($utilisateurs)): ?>
                    <tr><td colspan="8" class="admin-empty">Aucun utilisateur inscrit pour le moment.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['nom']) ?></strong></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td><?= $u['nb_favoris'] ?></td>
                        <td><?= $u['nb_visites'] ?></td>
                        <td><?= $u['nb_quiz'] ?></td>
                        <td>
                            <a href="utilisateurs.php?supprimer=<?= $u['id'] ?>"
                               class="btn-delete"
                               onclick="return confirm('Supprimer le compte de <?= htmlspecialchars($u['nom']) ?> ? Cette action est irréversible.');">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>