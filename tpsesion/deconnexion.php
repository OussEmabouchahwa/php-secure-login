<?php
session_start();
session_destroy(); // Détruit toutes les données de session
header("Location: login.php"); // Renvoie vers la page de connexion
exit();
?>