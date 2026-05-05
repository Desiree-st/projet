<?php
include 'da.php'; // On utilise la connexion avec le port 3307

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Nettoyage des données (protection contre les failles de base)
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $contenu = htmlspecialchars($_POST['contenu']);

    try {
        // Préparation de la requête SQL
        $sql = "INSERT INTO messages (nom, email, sujet, contenu) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        // Exécution
        if ($stmt->execute([$nom, $email, $sujet, $contenu])) {
            // Redirection vers la page avec un message de succès
            header("Location: formulaire_contact.php?sent=1");
            exit();
        }
    } catch (PDOException $e) {
        die("Erreur lors de l'enregistrement : " . $e->getMessage());
    }
}
?>