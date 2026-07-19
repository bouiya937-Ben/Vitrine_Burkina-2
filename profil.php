<?php
session_start();
if (!isset($_SESSION['utilisateur'])) {
    header('Location: connexion_user.php');
    exit;
}
require 'connexion.php';
$user_id = $_SESSION['utilisateur']['id'];

// Recharger les infos utilisateur depuis la base (toujours à jour)
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$succes = '';
$erreur = '';

// ===== TRAITEMENT DU FORMULAIRE =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- Modifier le nom ---
    if (isset($_POST['action']) && $_POST['action'] === 'modifier_nom') {
        $nouveau_nom = trim($_POST['nom'] ?? '');
        if (empty($nouveau_nom)) {
            $erreur = 'Le nom ne peut pas être vide.';
        } else {
            $pdo->prepare("UPDATE utilisateurs SET nom = ? WHERE id = ?")->execute([$nouveau_nom, $user_id]);
            $_SESSION['utilisateur']['nom'] = $nouveau_nom;
            $succes = 'Nom mis à jour avec succès !';
        }
    }

    // --- Modifier le mot de passe ---
    if (isset($_POST['action']) && $_POST['action'] === 'modifier_mdp') {
        $mdp_actuel = $_POST['mdp_actuel'] ?? '';
        $nouveau_mdp = $_POST['nouveau_mdp'] ?? '';
        $confirmation = $_POST['confirmation_mdp'] ?? '';

        if (!password_verify($mdp_actuel, $user['mot_de_passe'])) {
            $erreur = 'Le mot de passe actuel est incorrect.';
        } elseif (strlen($nouveau_mdp) < 6) {
            $erreur = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
        } elseif ($nouveau_mdp !== $confirmation) {
            $erreur = 'Les mots de passe ne correspondent pas.';
        } else {
            $hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?")->execute([$hash, $user_id]);
            $succes = 'Mot de passe modifié avec succès !';
        }
    }

    // --- Modifier la photo de profil ---
    if (isset($_POST['action']) && $_POST['action'] === 'modifier_photo') {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
            $extensions_autorisees = ['jpg', 'jpeg', 'png', 'webp'];
            $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $taille_max = 3 * 1024 * 1024; // 3 Mo

            if (!in_array($extension, $extensions_autorisees)) {
                $erreur = 'Format non autorisé. Utilisez JPG, PNG ou WEBP.';
            } elseif ($_FILES['photo']['size'] > $taille_max) {
                $erreur = 'L\'image ne doit pas dépasser 3 Mo.';
            } else {
                $nouveau_nom_fichier = 'user_' . $user_id . '_' . time() . '.' . $extension;
                $chemin_destination = '../var/www/html/burkina-regions/assets/images/profils/' . $nouveau_nom_fichier;
                $chemin_destination = 'assets/images/profils/' . $nouveau_nom_fichier;

                if (move_uploaded_file($_FILES['photo']['tmp_name'], $chemin_destination)) {
                    // Supprimer l'ancienne photo si elle existe
                    if (!empty($user['photo']) && file_exists($user['photo'])) {
                        unlink($user['photo']);
                    }
                    $pdo->prepare("UPDATE utilisateurs SET photo = ? WHERE id = ?")
                        ->execute([$chemin_destination, $user_id]);
                    $succes = 'Photo de profil mise à jour !';
                } else {
                    $erreur = 'Erreur lors de l\'envoi de la photo.';
                }
            }
        } else {
            $erreur = 'Veuillez sélectionner une image.';
        }
    }

    // Recharger les données utilisateur après modification
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
}

// Favoris et historique
$fav = $pdo->prepare("
    SELECT r.id, r.nom, r.chef_lieu, r.image_principale
    FROM favoris f JOIN regions r ON f.region_id = r.id
    WHERE f.utilisateur_id = ? ORDER BY f.created_at DESC
");
$fav->execute([$user_id]);
$favoris = $fav->fetchAll();

$hist = $pdo->prepare("
    SELECT DISTINCT r.id, r.nom, r.chef_lieu, r.image_principale,
           MAX(h.visité_at) as derniere_visite
    FROM historique h JOIN regions r ON h.region_id = r.id
    WHERE h.utilisateur_id = ?
    GROUP BY r.id ORDER BY derniere_visite DESC LIMIT 8
");
$hist->execute([$user_id]);
$historique = $hist->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — Burkina Faso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/profil.css">
</head>
<body>
<nav id="navbar">
    <a href="index.php" class="nav-logo">
        <img src="assets/images/logo.png" alt="Logo" class="logo-blason" onerror="this.style.display='none'">
        Burkina Faso
    </a>
    <div class="nav-links-right">
        <a href="index.php#regions" class="nav-back">Toutes les régions</a>
        <a href="deconnexion.php" class="nav-back">Déconnexion</a>
    </div>
</nav>

<div class="profil-container">

    <?php if ($succes): ?>
    <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
    <?php endif; ?>
    <?php if ($erreur): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <div class="profil-header">
        <div class="profil-avatar">
            <?php if (!empty($user['photo']) && file_exists($user['photo'])): ?>
                <img src="<?= htmlspecialchars($user['photo']) ?>" alt="Photo de profil">
            <?php else: ?>
                <?= strtoupper(substr($user['nom'], 0, 1)) ?>
            <?php endif; ?>
        </div>
        <div class="profil-info">
            <h1><?= htmlspecialchars($user['nom']) ?></h1>
            <p><?= htmlspecialchars($user['email']) ?></p>
        </div>
        <button class="btn-toggle-settings" id="btn-toggle-settings">⚙️ Modifier mon profil</button>
    </div>

    <!-- ===== PANNEAU DE PARAMÈTRES (masqué par défaut) ===== -->
    <div class="profil-settings" id="profil-settings" style="display:none;">

        <div class="settings-grid">

            <!-- Photo de profil -->
            <div class="settings-card">
                <h3>📷 Photo de profil</h3>
                <form method="POST" enctype="multipart/form-data" class="settings-form">
                    <input type="hidden" name="action" value="modifier_photo">
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
                    <button type="submit" class="btn-save-small">Mettre à jour la photo</button>
                </form>
            </div>

            <!-- Modifier le nom -->
            <div class="settings-card">
                <h3>👤 Nom complet</h3>
                <form method="POST" class="settings-form">
                    <input type="hidden" name="action" value="modifier_nom">
                    <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                    <button type="submit" class="btn-save-small">Mettre à jour le nom</button>
                </form>
            </div>

            <!-- Modifier le mot de passe -->
            <div class="settings-card settings-card--wide">
                <h3>🔒 Changer le mot de passe</h3>
                <form method="POST" class="settings-form settings-form--row">
                    <input type="hidden" name="action" value="modifier_mdp">
                    <input type="password" name="mdp_actuel" placeholder="Mot de passe actuel" required>
                    <input type="password" name="nouveau_mdp" placeholder="Nouveau mot de passe" required>
                    <input type="password" name="confirmation_mdp" placeholder="Confirmer le nouveau" required>
                    <button type="submit" class="btn-save-small">Changer le mot de passe</button>
                </form>
            </div>

        </div>
    </div>

    <?php if (!empty($favoris)): ?>
    <section class="profil-section">
        <h2>❤️ Mes régions favorites (<?= count($favoris) ?>)</h2>
        <div class="profil-grid">
            <?php foreach ($favoris as $r): ?>
            <a href="region.php?id=<?= $r['id'] ?>" class="profil-card">
                <img src="assets/images/<?= htmlspecialchars($r['image_principale']) ?>"
                     alt="<?= htmlspecialchars($r['nom']) ?>"
                     onerror="this.src='assets/images/logo.png'">
                <div class="profil-card-info">
                    <strong><?= htmlspecialchars($r['nom']) ?></strong>
                    <span><?= htmlspecialchars($r['chef_lieu']) ?></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php else: ?>
    <div class="profil-empty">
        <p>Vous n'avez pas encore de régions favorites.</p>
        <a href="index.php#regions">Explorer les régions →</a>
    </div>
    <?php endif; ?>

    <?php if (!empty($historique)): ?>
    <section class="profil-section">
        <h2>🕐 Récemment visitées</h2>
        <div class="profil-grid">
            <?php foreach ($historique as $r): ?>
            <a href="region.php?id=<?= $r['id'] ?>" class="profil-card">
                <img src="assets/images/<?= htmlspecialchars($r['image_principale']) ?>"
                     alt="<?= htmlspecialchars($r['nom']) ?>"
                     onerror="this.src='assets/images/logo.png'">
                <div class="profil-card-info">
                    <strong><?= htmlspecialchars($r['nom']) ?></strong>
                    <span><?= htmlspecialchars($r['chef_lieu']) ?></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</div>

<footer class="footer">
    <p>© 2025–2026 · Vitrine du <strong>Burkina Faso</strong> · Projet Web Dynamique</p>
</footer>

<script>
document.getElementById('btn-toggle-settings').addEventListener('click', () => {
    const panel = document.getElementById('profil-settings');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
});
</script>
</body>
</html>