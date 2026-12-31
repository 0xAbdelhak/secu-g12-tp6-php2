<?php
session_start(); // Slide [sessions]
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['persons'])) { // Slide [conditions]
    $id = (int)($_POST['id'] ?? 0) - 1;
    if (isset($_SESSION['persons'][$id])) { array_splice($_SESSION['persons'], $id, 1); } // Slide [arrays]
}
header('Location: index.php'); exit; // Slide [redirection]
