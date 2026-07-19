<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../connexion.php';

$message = '';

if (isset($_GET['supprimer'])) {
    $id_suppr = (int)$_GET['supprimer'];
    $pdo->prepare("DELETE FROM quiz_scores WHERE id = ?")->execute([$id_suppr]);
    $message = 'Score supprimé.';
}

$scores = $pdo->query("
    SELECT q.*, ROUND((q.score/q.total)*100) as pourcentage
    FROM quiz_scores q
    ORDER BY pourcentage DESC, q.created_at ASC
")->fetchAll();

$total_questions = $pdo->query("SELECT COUNT(*) FROM quiz_questions")->fetchColumn();
$moyenne = $pdo->query("SELECT ROUND(AVG((score/total)*100)) FROM quiz_scores")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Quiz — Admin</title>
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
        <div class="admin-nav-links">
            <a href="index.php">← Tableau de bord</a>
            <a href="regions.php">Régions</a>
            <a href="utilisateurs.php">Utilisateurs</a>
            <a href="logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="admin-container">
        <h1 class="admin-title">Gestion du Quiz</h1>

        <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card"><span class="stat-num"><?= $total_questions ?></span><span class="stat-lbl">Questions</span></div>
            <div class="stat-card"><span class="stat-num"><?= count($scores) ?></span><span class="stat-lbl">Parties jouées</span></div>
            <div class="stat-card"><span class="stat-num"><?= $moyenne ?: 0 ?>%</span><span class="stat-lbl">Score moyen</span></div>
            <div class="stat-card stat-card--gold">
                <span class="stat-num">🏆 <?= !empty($scores) ? htmlspecialchars($scores[0]['pseudo']) : '—' ?></span>
                <span class="stat-lbl">Champion actuel</span>
            </div>
        </div>

        <div class="admin-section" style="margin-top:1.5rem;">
            <div class="admin-section-header">
                <h2>Classement complet</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr><th>Rang</th><th>Pseudo</th><th>Score</th><th>%</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($scores)): ?>
                    <tr><td colspan="6" class="admin-empty">Aucun score enregistré.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($scores as $i => $s): ?>
                    <tr>
                        <td><?= $i+1 ?> <?= $i===0?'🥇':($i===1?'🥈':($i===2?'🥉':'')) ?></td>
                        <td><strong><?= htmlspecialchars($s['pseudo']) ?></strong></td>
                        <td><?= $s['score'] ?>/<?= $s['total'] ?></td>
                        <td><?= $s['pourcentage'] ?>%</td>
                        <td><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                        <td>
                            <a href="quiz_admin.php?supprimer=<?= $s['id'] ?>"
                               class="btn-delete"
                               onclick="return confirm('Supprimer ce score ?');">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>