<?php
session_start(); // Slide [sessions]
$persons = $_SESSION['persons'] ?? [];
$points = 0;
foreach ($persons as $p) { $points += (int)$p['points']; } // Slide [foreach]
$payload = ['data' => $persons, 'lignes' => count($persons), 'points' => $points];
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Console Tableau</title></head><body>
<pre><?php echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); // Slide [json] ?></pre>
<a href="index.php">Retour</a></body></html>
