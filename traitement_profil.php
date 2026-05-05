<?php
session_start();
require_once('da.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $id = $_SESSION['user_id'];

    $sql = "UPDATE utilisateurs SET prenom = ?, nom = ?, email = ? WHERE id_utilisateur = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$prenom, $nom, $email, $id])) {
        // Mettre à jour la session pour que le changement soit visible partout immédiatement
        $_SESSION['prenom'] = $prenom;
        $_SESSION['email'] = $email;
        header("Location: index.php?success=profil_mis_a_jour");
    } else {
        echo "Erreur lors de la mise à jour.";
    }
}
?>