<?php
session_start();
require 'connexion.php';

$pseudo = trim($_POST['pseudo'] ?? 'Anonyme');
$score  = (int)($_POST['score'] ?? 0);
$total  = (int)($_POST['total'] ?? 10);
$user_id = $_SESSION['utilisateur']['id'] ?? null;

$stmt = $pdo->prepare("INSERT INTO quiz_scores (utilisateur_id, pseudo, score, total) VALUES (?, ?, ?, ?)");
$stmt->execute([$user_id, $pseudo, $score, $total]);

echo json_encode(['status' => 'ok']);
?>