<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../connexion.php';
$page_actuelle = 'dashboard';

$total_regions   = $pdo->query("SELECT COUNT(*) FROM regions")->fetchColumn();
$total_provinces = $pdo->query("SELECT COUNT(*) FROM provinces")->fetchColumn();
$total_visites   = $pdo->query("SELECT COUNT(*) FROM visites")->fetchColumn();

$top_regions = $pdo->query("
    SELECT r.nom, r.chef_lieu, COUNT(h.id) as nb_visites
    FROM historique h JOIN regions r ON h.region_id = r.id
    GROUP BY r.id ORDER BY nb_visites DESC LIMIT 5
")->fetchAll();

$meilleur_quiz = $pdo->query("
    SELECT pseudo, score, total, ROUND((score/total)*100) as pourcentage
    FROM quiz_scores ORDER BY pourcentage DESC, created_at ASC LIMIT 1
")->fetch();

$total_parties_quiz = $pdo->query("SELECT COUNT(*) FROM quiz_scores")->fetchColumn();

$top5_quiz = $pdo->query("
    SELECT pseudo, score, total, ROUND((score/total)*100) as pourcentage
    FROM quiz_scores ORDER BY pourcentage DESC, created_at ASC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord — Admin</title>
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
            <h1 class="admin-title">Tableau de bord</h1>

            <div class="stats-grid">
                <div class="stat-card"><span class="stat-num"><?= $total_regions ?></span><span class="stat-lbl">Régions</span></div>
                <div class="stat-card"><span class="stat-num"><?= $total_provinces ?></span><span class="stat-lbl">Provinces</span></div>
                <div class="stat-card"><span class="stat-num"><?= $total_visites ?></span><span class="stat-lbl">Total des visites</span></div>
                <div class="stat-card"><span class="stat-num"><?= $total_parties_quiz ?></span><span class="stat-lbl">Parties de quiz</span></div>
            </div>

            <div class="admin-grid-2" style="margin-top:1.5rem;">
                <div class="admin-section">
                    <div class="admin-section-header"><h2>🔥 Régions les plus visitées</h2></div>
                    <?php if (!empty($top_regions)): ?>
                    <table class="admin-table">
                        <thead><tr><th>Région</th><th>Chef-lieu</th><th>Visites</th></tr></thead>
                        <tbody>
                            <?php foreach ($top_regions as $r): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($r['nom']) ?></strong></td>
                                <td><?= htmlspecialchars($r['chef_lieu']) ?></td>
                                <td><?= $r['nb_visites'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <p class="admin-empty">Aucune donnée disponible.</p>
                    <?php endif; ?>
                </div>

                <div class="admin-section">
                    <div class="admin-section-header">
                        <h2>🎯 Classement du Quiz</h2>
                        <a href="quiz_admin.php" class="btn-primary">Voir tout</a>
                    </div>
                    <?php if (!empty($top5_quiz)): ?>
                    <table class="admin-table">
                        <thead><tr><th>#</th><th>Pseudo</th><th>Score</th></tr></thead>
                        <tbody>
                            <?php foreach ($top5_quiz as $i => $s): ?>
                            <tr>
                                <td><?= $i+1 ?> <?= $i===0?'🥇':($i===1?'🥈':($i===2?'🥉':'')) ?></td>
                                <td><?= htmlspecialchars($s['pseudo']) ?></td>
                                <td><?= $s['score'] ?>/<?= $s['total'] ?> (<?= $s['pourcentage'] ?>%)</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <p class="admin-empty">Aucun score enregistré.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>