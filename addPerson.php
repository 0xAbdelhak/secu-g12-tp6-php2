<?php
session_start(); // Slide [sessions]
if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Slide [conditions]
    $_SESSION['persons'][] = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prenom' => trim($_POST['prenom'] ?? ''),
        'points' => (int)($_POST['points'] ?? 0),
    ];
}
header('Location: index.php'); exit; // Slide [redirection]
