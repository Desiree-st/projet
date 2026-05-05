<?php
session_start();
require_once('da.php');

// On vérifie que l'utilisateur est bien connecté et qu'il a écrit quelque chose
if (isset($_SESSION['user_id']) && !empty($_POST['message'])) {
    $id_user = $_SESSION['user_id'];
    $message = htmlspecialchars($_POST['message']); // Sécurité contre les failles XSS

    try {
        $req = $pdo->prepare("INSERT INTO commentaires (id_utilisateur, message, date_commentaire) VALUES (?, ?, NOW())");
        $req->execute([$id_user, $message]);
        
        // On redirige vers le formulaire avec un message de succès
        header("Location: formulaire.php?post=success");
    } catch (Exception $e) {
        die("Erreur lors de la publication : " . $e->getMessage());
    }
} else {
    header("Location: formulaire.php");
}
exit();