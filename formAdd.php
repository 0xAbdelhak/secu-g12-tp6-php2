<?php session_start(); // Slide [sessions] ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Ajouter</title></head><body>
<form action="addPerson.php" method="post">
  <label>Nom: <input type="text" name="nom" required></label><br>
  <label>Prénom: <input type="text" name="prenom" required></label><br>
  <label>Points: <input type="number" name="points" required></label><br>
  <button type="submit">Ajouter</button> <a href="index.php">Annuler</a>
</form></body></html>
