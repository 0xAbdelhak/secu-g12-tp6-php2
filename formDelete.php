<?php session_start(); // Slide [sessions] ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Supprimer</title></head><body>
<form action="deletePerson.php" method="post">
  <label>N° ligne (id): <input type="number" name="id" min="1" required></label><br>
  <button type="submit">Supprimer</button> <a href="index.php">Annuler</a>
</form></body></html>
