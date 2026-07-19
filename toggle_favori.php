<?php
session_start();
require 'connexion.php';
header('Content-Type: application/json');

if (!isset($_SESSION['utilisateur'])) {
    echo json_encode(['status' => 'non_connecte']);
    exit;
}

$region_id = (int)($_POST['region_id'] ?? 0);
$user_id   = $_SESSION['utilisateur']['id'];

if ($region_id === 0) {
    echo json_encode(['status' => 'erreur']);
    exit;
}

$check = $pdo->prepare("SELECT id FROM favoris WHERE utilisateur_id = ? AND region_id = ?");
$check->execute([$user_id, $region_id]);

if ($check->fetch()) {
    $pdo->prepare("DELETE FROM favoris WHERE utilisateur_id = ? AND region_id = ?")->execute([$user_id, $region_id]);
    echo json_encode(['status' => 'retiré', 'message' => 'Retiré des favoris']);
} else {
    $pdo->prepare("INSERT INTO favoris (utilisateur_id, region_id) VALUES (?, ?)")->execute([$user_id, $region_id]);
    echo json_encode(['status' => 'ajouté', 'message' => 'Ajouté aux favoris']);
}
?>