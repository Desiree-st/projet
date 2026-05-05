<?php
session_start();
require_once('da.php'); // Ton fichier de connexion

// 1. Vérification : Utilisateur non connecté ?
if (!isset($_SESSION['user_id'])) {
    header("Location: formulaire.php?message=login_required");
    exit();
}

// 2. Vérification : Panier vide ? 
// On ne redirige pas si le panier est vide APRÈS le traitement, 
// donc on vérifie seulement si on n'a pas déjà un ID de commande à afficher.
if (empty($_SESSION['panier']) && !isset($_GET['success_id'])) {
    header("Location: routine.php");
    exit();
}

$id_utilisateur = $_SESSION['user_id']; 
$total_ttc = 0;
$id_commande = null;

// On ne traite la commande que si le panier n'est pas vide
if (!empty($_SESSION['panier'])) {
    try {
        $pdo->beginTransaction();

        // Calcul du total réel côté serveur
        foreach ($_SESSION['panier'] as $id => $quantite) {
            $stmt = $pdo->prepare("SELECT prix FROM produits WHERE id_produit = ?");
            $stmt->execute([$id]);
            $produit = $stmt->fetch();
            if ($produit) {
                $total_ttc += $produit['prix'] * $quantite;
            }
        }

        // Insertion dans la table 'commandes'
        $reqCmd = $pdo->prepare("INSERT INTO commandes (id_utilisateur, total_ttc, statut) VALUES (?, ?, 'en attente')");
        $reqCmd->execute([$id_utilisateur, $total_ttc]);
        $id_commande = $pdo->lastInsertId();

        // Insertion des détails
        $reqDetail = $pdo->prepare("INSERT INTO details_commandes (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");

        foreach ($_SESSION['panier'] as $id => $quantite) {
            $stmt = $pdo->prepare("SELECT prix FROM produits WHERE id_produit = ?");
            $stmt->execute([$id]);
            $p = $stmt->fetch();
            if ($p) {
                $reqDetail->execute([$id_commande, $id, $quantite, $p['prix']]);
            }
        }

        $pdo->commit();
        $_SESSION['panier'] = array(); // Vider le panier
        
        // Redirection pour éviter de renvoyer le formulaire en actualisant
        header("Location: confirmation.php?success_id=" . $id_commande);
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erreur lors de la commande : " . $e->getMessage());
    }
}

// Récupération de l'ID pour l'affichage
$display_id = $_GET['success_id'] ?? $id_commande;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande Validée - DK Boutique</title>
    <style>
        * { padding: 0; margin: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background-color: aliceblue; min-height: 100vh; display: flex; flex-direction: column; }
        
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 2rem; color: white;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
        }

        .success-container {
            max-width: 600px; margin: 80px auto; background: white;
            padding: 40px; border-radius: 20px; text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .icon-box {
            width: 80px; height: 80px; background: #4caf50; color: white;
            border-radius: 50%; display: flex; align-items: center; 
            justify-content: center; font-size: 40px; margin: 0 auto 20px;
        }

        h1 { color: #4f4a98; margin-bottom: 15px; font-size: 1.8rem; }
        p { color: #666; margin-bottom: 30px; line-height: 1.6; }
        
        .order-number {
            display: inline-block; background: #f0edff; color: #4f4a98;
            padding: 10px 20px; border-radius: 10px; font-weight: bold;
            font-size: 1.2rem; margin-bottom: 30px;
        }

        .btn-home {
            display: block; background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            color: white; text-decoration: none; padding: 15px;
            border-radius: 12px; font-weight: bold; transition: 0.3s;
        }

        .btn-home:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(189, 63, 160, 0.4); }

        .footer {
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            padding: 2rem 0; text-align: center; color: white; margin-top: auto;
        }
    </style>
</head>
<body>

<header>
    <div class="logo"><img src="../image/téléchargé (1).jpg" height="50px"></div>
</header>

<main>
    <div class="success-container">
        <div class="icon-box">✓</div>
        <h1>Merci pour votre confiance !</h1>
        <p>Votre commande a été enregistrée avec succès. Notre équipe prépare vos produits avec soin.</p>
        
        <div class="order-number">
            Commande n°<?php echo htmlspecialchars($display_id); ?>
        </div>

        <a href="routine.php" class="btn-home">Retour à la boutique</a>
    </div>
</main>

<footer class="footer">
    <p>&copy; 2026 DK BOUTIQUE - Votre beauté, notre priorité</p>
</footer>

</body>
</html>