<?php
session_start(); // Slide [sessions]
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}
$persons = $_SESSION['persons'];
$lignes = count($persons);
$points = 0; // Slide [variables]
foreach ($persons as $p) { $points += (int)$p['points']; } // Slide [foreach]
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>TP6 Part 2</title><link rel="stylesheet" href="style.css"></head><body>
<table id="table1" border="1"><thead><tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th><th>Select</th></tr></thead><tbody>
<?php foreach ($persons as $i => $p): ?>
<tr class="row"><td class="col_number"><?php echo $i + 1; ?></td><td class="col_text"><?php echo htmlspecialchars($p['nom']); ?></td><td class="col_text"><?php echo htmlspecialchars($p['prenom']); ?></td><td class="col_number"><?php echo (int)$p['points']; ?></td><td class="col_chkbox"><input type="checkbox" name="selected[]" value="<?php echo $i; ?>"></td></tr>
<?php endforeach; ?>
</tbody></table>
<p><?php echo $lignes; ?> ligne(s) — Total point(s) = <?php echo $points; ?></p>
<a href="formAdd.php">Ajouter</a> <a href="formDelete.php">Supprimer</a> <a href="dataJson.php">Console Tableau</a>
</body></html>
