<?php
require_once('da.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id_produit']);
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $desc = $_POST['description'];
    $img = $_POST['images'];

    $sql = "UPDATE produits SET nom = ?, prix = ?, description = ?, images = ? WHERE id_produit = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$nom, $prix, $desc, $img, $id])) {
        header("Location: admin.php?message=Mis à jour avec succès");
    } else {
        echo "Erreur lors de la mise à jour.";
    }
}
?>