<?php
session_start();
session_destroy(); // On efface toutes les variables de session (user_id, panier, etc.)

header("Location: index.php"); // Retour à l'accueil
exit();
?>