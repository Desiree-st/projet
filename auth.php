<?php
session_start();
require_once('da.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $email = $_POST['email'];
    $mdp_saisi = $_POST['password'];

    if ($action == 'register') {
        // INSCRIPTION
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $pass_hache = password_hash($mdp_saisi, PASSWORD_DEFAULT);
        
        $req = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, 'client')");
        $req->execute([$nom, $prenom, $email, $pass_hache]);
        
        $_SESSION['user_id'] = $pdo->lastInsertId();
        // ON AJOUTE CECI POUR LE MENU GOOGLE
        $_SESSION['prenom'] = $prenom;
        $_SESSION['email'] = $email;
        
    } else {
        // CONNEXION
        $req = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $req->execute([$email]);
        $user = $req->fetch();

        if ($user && password_verify($mdp_saisi, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id_utilisateur'];
            // ON AJOUTE CECI POUR LE MENU GOOGLE
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['email'] = $user['email'];
        } else {
            die("Erreur : Identifiants incorrects.");
        }
    }

    header("Location: formulaire.php?auth=success");
    exit();
}