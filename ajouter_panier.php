<?php
session_start();

if (isset($_POST['id_produit'])) {
    $id = $_POST['id_produit'];
    $qty = isset($_POST['quantite']) ? (int)$_POST['quantite'] : 1;

    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
    }

    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] += $qty;
    } else {
        $_SESSION['panier'][$id] = $qty;
    }
}

// --- C'EST CETTE PARTIE QU'IL FAUT CHANGER ---

// Au lieu de : header("Location: panier.php");
// On utilise HTTP_REFERER pour revenir à la page précédente
if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    // Si on ne sait pas d'où il vient, on le renvoie par défaut vers les produits
    header("Location: soin.php"); 
}
exit();