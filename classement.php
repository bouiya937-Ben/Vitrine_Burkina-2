<?php
session_start();
require 'connexion.php';

$user = $_SESSION['utilisateur'] ?? null;

$top = $pdo->query("
    SELECT pseudo, score, total, created_at,
           ROUND((score/total)*100) as pourcentage
    FROM quiz_scores
    ORDER BY pourcentage DESC, created_at DESC
    LIMIT 20
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Classement du Quiz — Burkina Faso</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/quiz.css">
</head>
<body>
<nav id="navbar">
<a href="index.php" class="nav-logo">
<img src="assets/images/logo.png" alt="Logo" class="logo-blason" onerror="this.style.display='none'">
            Burkina Faso
</a>
<div class="nav-links-right">
<a href="index.php" class="nav-back">🏠 Accueil</a>
<a href="index.php#regions" class="nav-back">Toutes les régions</a>
<a href="quiz.php" class="nav-back">🎯 Refaire le quiz</a>
<?php if ($user): ?>
<div class="nav-user">
<span class="nav-user-name">👤 <?= htmlspecialchars(explode(' ', $user['nom'])[0]) ?></span>
<div class="nav-user-dropdown">
<a href="profil.php">Mon profil</a>
<a href="deconnexion.php">Déconnexion</a>
</div>
</div>
<?php else: ?>
<a href="connexion_user.php" class="nav-back">Connexion</a>
<?php endif; ?>
</div>
</nav>
<div class="classement-container">
<h1>🏆 Classement du Quiz</h1>
<p class="classement-sub">Les meilleurs scores des visiteurs du site</p>
<table class="classement-table">
<thead>
<tr><th>Rang</th><th>Pseudo</th><th>Score</th><th>%</th><th>Date</th></tr>
</thead>
<tbody>
<?php foreach ($top as $i => $s): ?>
<tr class="<?= $i < 3 ? 'rang-top' : '' ?>">
<td><?= $i + 1 ?> <?= $i === 0 ? '🥇' : ($i === 1 ? '🥈' : ($i === 2 ? '🥉' : '')) ?></td>
<td><?= htmlspecialchars($s['pseudo']) ?></td>
<td><?= $s['score'] ?> / <?= $s['total'] ?></td>
<td><?= $s['pourcentage'] ?>%</td>
<td><?= date('d/m/Y', strtotime($s['created_at'])) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php if (empty($top)): ?>
<p class="classement-vide">Aucun score enregistré. <a href="quiz.php">Soyez le premier !</a></p>
<?php endif; ?>
</div>
<div class="classement-actions">
<a href="quiz.php" class="btn-primary">🎯 Refaire le quiz</a>
</div>
<footer class="footer">
<p>© 2025–2026 · Vitrine du <strong>Burkina Faso</strong> · Projet Web Dynamique</p>
</footer>
</body>
</html>