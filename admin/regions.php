<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../connexion.php';
$page_actuelle = 'regions';

$message = '';
if (isset($_GET['supprimer'])) {
    $pdo->prepare("DELETE FROM regions WHERE id = ?")->execute([(int)$_GET['supprimer']]);
    $message = 'Région supprimée avec succès.';
}

$regions = $pdo->query("
    SELECT r.*, COUNT(p.id) as nb_provinces
    FROM regions r
    LEFT JOIN provinces p ON p.region_id = r.id
    GROUP BY r.id ORDER BY r.id
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des régions — Admin</title>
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
            <h1 class="admin-title">Gestion des régions (<?= count($regions) ?>)</h1>

            <?php if ($message): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="admin-section">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th><th>Nom</th><th>Chef-lieu</th><th>Population</th>
                            <th>Superficie</th><th>Provinces</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($regions as $r): ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><strong><?= htmlspecialchars($r['nom']) ?></strong></td>
                            <td><?= htmlspecialchars($r['chef_lieu']) ?></td>
                            <td><?= $r['population'] ? number_format($r['population'], 0, ',', ' ') : 'N/A' ?></td>
                            <td><?= $r['superficie'] ? number_format($r['superficie'], 0, ',', ' ').' km²' : 'N/A' ?></td>
                            <td><?= $r['nb_provinces'] ?></td>
                            <td>
                                <a href="edit_region.php?id=<?= $r['id'] ?>" class="btn-edit">Modifier</a>
                                <a href="../region.php?id=<?= $r['id'] ?>" target="_blank" class="btn-view">Voir</a>
                                <a href="regions.php?supprimer=<?= $r['id'] ?>"
                                   class="btn-delete"
                                   onclick="return confirm('Supprimer <?= htmlspecialchars($r['nom']) ?> ?');">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>