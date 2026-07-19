<?php
session_start();
if (isset($_SESSION['utilisateur'])) {
    header('Location: index.php');
    exit;
}
require 'connexion.php';
$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mdp'] ?? '';
    $mdp2  = $_POST['mdp2'] ?? '';

    if (empty($nom) || empty($email) || empty($mdp)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } elseif (strlen($mdp) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($mdp !== $mdp2) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $erreur = 'Cette adresse email est déjà utilisée.';
        } else {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $hash]);
            $succes = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte — Burkina Faso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-logo">
            <img src="assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
            <h1>Burkina Faso</h1>
            <p>Créer un compte</p>
        </div>
        <?php if ($succes): ?>
        <div class="alert alert-success"><?= $succes ?></div>
        <a href="connexion_user.php" class="btn-auth">Se connecter →</a>
        <?php else: ?>
        <?php if ($erreur): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="nom" placeholder="Ex: Benoît Ouiya" required
                       value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" placeholder="email@exemple.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mdp" placeholder="Minimum 6 caractères" required>
            </div>
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="mdp2" placeholder="Répétez le mot de passe" required>
            </div>
            <button type="submit" class="btn-auth">Créer mon compte</button>
        </form>
        <?php endif; ?>
        <div class="auth-footer">
            <p>Déjà un compte ? <a href="connexion_user.php">Se connecter</a></p>
            <p><a href="index.php">← Continuer sans compte</a></p>
        </div>
    </div>
</body>
</html>