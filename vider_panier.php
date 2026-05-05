<?php
session_start();
unset($_SESSION['panier']); // Supprime uniquement le panier
header("Location: panier.php");
exit();
?>