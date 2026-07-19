<?php
session_start();
if (isset($_SESSION['utilisateur'])) {
    header('Location: index.php');
    exit;
}
require 'connexion.php';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mdp'] ?? '';

    if (empty($email) || empty($mdp)) {
        $erreur = 'Tous les champs sont obligatoires.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($mdp, $user['mot_de_passe'])) {
            $_SESSION['utilisateur'] = [
                'id'  => $user['id'],
                'nom' => $user['nom'],
                'email' => $user['email']
            ];
            $retour = $_GET['retour'] ?? '';
            header('Location: ' . ($retour === 'quiz' ? 'quiz.php' : 'index.php'));
            exit;

        } else {
            $erreur = 'Email ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Burkina Faso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-logo">
            <img src="assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
            <h1>Burkina Faso</h1>
            <p>Connexion à votre compte</p>
        </div>
        <?php if ($erreur): ?>
        <div class="alert alert-error"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Adresse email</label>
                <input type="email" name="email" placeholder="email@exemple.com" required autofocus
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mdp" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-auth">Se connecter</button>
        </form>
        <div class="auth-footer">
            <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
            <p><a href="index.php">← Continuer sans compte</a></p>
        </div>
    </div>
</body>
</html>