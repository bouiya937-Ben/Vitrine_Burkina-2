<?php
// Ce fichier doit être inclus après avoir établi $pdo et $page_actuelle
$visiteurs_uniques  = $pdo->query("SELECT COUNT(DISTINCT ip) FROM visites")->fetchColumn();
$visites_aujourdhui = $pdo->query("SELECT COUNT(*) FROM visites WHERE DATE(created_at) = CURDATE()")->fetchColumn();
$total_users        = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
?>
<aside class="admin-sidebar">

    <div class="admin-sidebar-section">
        <div class="admin-sidebar-title">Vue d'ensemble</div>
        <a href="index.php" class="admin-sidebar-link <?= $page_actuelle === 'dashboard' ? 'actif' : '' ?>">
            <span class="admin-sidebar-icon">📊</span> Tableau de bord
        </a>
    </div>

    <div class="admin-sidebar-section">
        <div class="admin-sidebar-title">Gestion</div>
        <a href="regions.php" class="admin-sidebar-link <?= $page_actuelle === 'regions' ? 'actif' : '' ?>">
            <span class="admin-sidebar-icon">🗺️</span> Régions
        </a>
        <a href="utilisateurs.php" class="admin-sidebar-link <?= $page_actuelle === 'utilisateurs' ? 'actif' : '' ?>">
            <span class="admin-sidebar-icon">👥</span> Utilisateurs
        </a>
        <a href="quiz_admin.php" class="admin-sidebar-link <?= $page_actuelle === 'quiz' ? 'actif' : '' ?>">
            <span class="admin-sidebar-icon">🎯</span> Quiz &amp; Scores
        </a>
    </div>

    <div class="admin-sidebar-section">
        <div class="admin-sidebar-title">Statistiques rapides</div>
        <div class="admin-sidebar-stats">
            <div class="sidebar-stat">
                <span class="sidebar-stat-label">🔴 Aujourd'hui</span>
                <span class="sidebar-stat-value live"><?= $visites_aujourdhui ?></span>
            </div>
            <div class="sidebar-stat">
                <span class="sidebar-stat-label">Visiteurs uniques</span>
                <span class="sidebar-stat-value"><?= $visiteurs_uniques ?></span>
            </div>
            <div class="sidebar-stat">
                <span class="sidebar-stat-label">Comptes créés</span>
                <span class="sidebar-stat-value"><?= $total_users ?></span>
            </div>
        </div>
    </div>

    <div class="admin-sidebar-section">
        <div class="admin-sidebar-title">Autres</div>
        <a href="../index.php" target="_blank" class="admin-sidebar-link">
            <span class="admin-sidebar-icon">🌐</span> Voir le site
        </a>
        <a href="logout.php" class="admin-sidebar-link">
            <span class="admin-sidebar-icon">🚪</span> Déconnexion
        </a>
    </div>

</aside>