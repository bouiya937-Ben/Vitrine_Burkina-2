<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../connexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id === 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM regions WHERE id = ?");
$stmt->execute([$id]);
$region = $stmt->fetch();
if (!$region) { header('Location: index.php'); exit; }

$succes = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom         = trim($_POST['nom'] ?? '');
    $chef_lieu   = trim($_POST['chef_lieu'] ?? '');
    $superficie  = trim($_POST['superficie'] ?? '');
    $population  = trim($_POST['population'] ?? '');
    $climat      = trim($_POST['climat'] ?? '');
    $ethnies     = trim($_POST['ethnies'] ?? '');
    $langues     = trim($_POST['langues'] ?? '');
    $sous_titre  = trim($_POST['sous_titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $potentialites = trim($_POST['potentialites'] ?? '');

    if (empty($nom) || empty($chef_lieu)) {
        $erreur = 'Le nom et le chef-lieu sont obligatoires.';
    } else {
        $stmt = $pdo->prepare("UPDATE regions SET
            nom=?, chef_lieu=?, superficie=?, population=?,
            climat=?, ethnies=?, langues=?, sous_titre=?,
            description=?, potentialites=?
            WHERE id=?");
        $stmt->execute([
            $nom, $chef_lieu,
            $superficie ?: null,
            $population ?: null,
            $climat, $ethnies, $langues, $sous_titre,
            $description, $potentialites,
            $id
        ]);
        $succes = 'Région mise à jour avec succès !';
        // Recharger les données
        $stmt2 = $pdo->prepare("SELECT * FROM regions WHERE id = ?");
        $stmt2->execute([$id]);
        $region = $stmt2->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier — <?= htmlspecialchars($region['nom']) ?></title>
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
            <a href="logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </nav>

    <div class="admin-container">
        <h1 class="admin-title">Modifier : <?= htmlspecialchars($region['nom']) ?></h1>

        <?php if ($succes): ?>
        <div class="alert alert-success"><?= $succes ?></div>
        <?php endif; ?>
        <?php if ($erreur): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" class="edit-form">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nom de la région *</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($region['nom']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Chef-lieu *</label>
                    <input type="text" name="chef_lieu" value="<?= htmlspecialchars($region['chef_lieu']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Superficie (km²)</label>
                    <input type="number" name="superficie" value="<?= $region['superficie'] ?>">
                </div>
                <div class="form-group">
                    <label>Population</label>
                    <input type="number" name="population" value="<?= $region['population'] ?>">
                </div>
                <div class="form-group">
                    <label>Climat</label>
                    <input type="text" name="climat" value="<?= htmlspecialchars($region['climat'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Ethnies</label>
                    <input type="text" name="ethnies" value="<?= htmlspecialchars($region['ethnies'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Langues</label>
                    <input type="text" name="langues" value="<?= htmlspecialchars($region['langues'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Sous-titre</label>
                    <input type="text" name="sous_titre" value="<?= htmlspecialchars($region['sous_titre'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Description courte</label>
                <textarea name="description" rows="4"><?= htmlspecialchars($region['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Potentialités (séparées par des virgules)</label>
                <textarea name="potentialites" rows="3"><?= htmlspecialchars($region['potentialites'] ?? '') ?></textarea>
            </div>

            <div class="form-actions">
                <a href="index.php" class="btn-cancel">Annuler</a>
                <button type="submit" class="btn-save">Enregistrer les modifications</button>
                <a href="../region.php?id=<?= $id ?>" target="_blank" class="btn-view">Voir la page →</a>
            </div>
        </form>
    </div>
</body>
</html>