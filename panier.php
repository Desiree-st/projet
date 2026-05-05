<?php 
session_start(); 
require_once('da.php'); 

// --- 1. GESTION DES ACTIONS (Supprimer / Vider) ---
if (isset($_GET['action'])) {
    if ($_GET['action'] == 'supprimer' && isset($_GET['id'])) {
        unset($_SESSION['panier'][$_GET['id']]);
        header("Location: panier.php");
        exit();
    }
    if ($_GET['action'] == 'vider') {
        unset($_SESSION['panier']);
        header("Location: panier.php");
        exit();
    }
}

// 2. Calcul du nombre total d'articles pour le badge
$nb_articles = 0;
if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $quantite) {
        $nb_articles += $quantite;
    }
}

$total_general = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier - DK Boutique</title>
    <style>
        * { padding: 0; margin: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: aliceblue; min-height: 100vh; display: flex; flex-direction: column; }
        
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 2rem; color: white;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
        }
        header nav ul { display: flex; list-style: none; align-items: center; }
        header nav ul li { margin: 0 20px; }
        header nav ul li a { text-decoration: none; color: white; font-weight: bold; }
        
        .user-dropdown { position: relative; display: flex; align-items: center; }
        .avatar-circle {
            width: 38px; height: 38px; background-color: #673ab7; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; cursor: pointer; transition: 0.3s;
        }

        .dropdown-content {
            display: none; position: absolute; top: 50px; right: 0;
            background-color: #2d2d2d; color: white; min-width: 280px;
            border-radius: 20px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); z-index: 999;
        }
        .user-dropdown:hover .dropdown-content { display: block; }

        main { flex: 1; }
        .panier-container {
            max-width: 800px; margin: 40px auto; background: white; 
            padding: 30px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h1 { color: #4f4a98; text-align: center; margin-bottom: 20px; font-size: 2.5rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 10px; border-bottom: 2px solid #4f4a98; color: #4f4a98; }
        td { padding: 15px 10px; border-bottom: 1px solid #eee; }
        
        .panier-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; margin-right: 10px; vertical-align: middle; }
        .total { text-align: right; font-size: 2rem; margin-top: 20px; color: #4f4a98; font-weight: bold; }
        
        .btn-supprimer { color: #ff5252; text-decoration: none; font-size: 0.8rem; font-weight: bold; }
        .btn-vider { 
            display: inline-block; color: #ff5252; text-decoration: none; 
            font-weight: bold; margin-top: 10px; border: 1px solid #ff5252; 
            padding: 8px 15px; border-radius: 8px; 
        }

        /* --- STYLES MODES DE PAIEMENT --- */
        .payment-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed #eee;
        }
        .payment-section h3 { color: #4f4a98; margin-bottom: 15px; }
        .payment-options { display: flex; gap: 15px; justify-content: center; margin-bottom: 20px; }
        
        .payment-card {
            border: 1px solid #ddd; padding: 12px 25px; border-radius: 10px;
            cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 10px;
            background: white; font-weight: 500;
        }
        
        /* Cacher le bouton radio par défaut */
        .payment-options input[type="radio"] { display: none; }

        /* Style quand l'option est sélectionnée */
        .payment-options input[type="radio"]:checked + .payment-card { 
            border: 2px solid #bd3fa0; 
            background-color: #fdf4fc; 
        }

        .btn-valider { 
            display: block; width: 100%; padding: 18px; text-align: center;
            text-decoration: none; border-radius: 12px; font-weight: bold;
            margin-top: 20px; background: linear-gradient(135deg, #4f4a98, #bd3fa0); 
            color: white; border: none; cursor: pointer; font-size: 1.1rem;
            text-transform: uppercase;
        }
        
        .footer { background: linear-gradient(135deg, #4f4a98, #bd3fa0); padding: 2rem 0; text-align: center; color: white; margin-top: 40px; }
    </style>
</head>
<body>

<header>
    <div class="logo"><img src="../image/téléchargé (1).jpg" height="50px" alt="Logo"></div>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="routine.php">Routine</a></li>
            <li>
                <a href="panier.php">
                    Panier 
                    <?php if ($nb_articles > 0): ?>
                        <span style="background: #bd3fa0; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;">
                            <?php echo $nb_articles; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </li>
             <?php if (isset($_SESSION['user_id'])): ?>
                <li class="user-dropdown">
                    <div class="avatar-circle"><?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?></div>
                    <div class="dropdown-content">
                        <p style="color: #bdc1c6; font-size: 0.85rem; text-align: center;"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                        <h3 style="text-align: center; margin: 10px 0;">Bonjour, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h3>
                        <a href="profil.php" style="display: block; border: 1px solid #5f6368; color: #e8eaed; text-align: center; text-decoration: none; padding: 8px; border-radius: 20px; font-size: 0.85rem; margin-bottom: 15px;">Gérer votre compte</a>
                        <a href="deconnexion.php" style="display: block; background-color: #1f1f1f; color: #ff5252; text-align: center; padding: 10px; text-decoration: none; border-radius: 10px;">➔ Se déconnecter</a>
                    </div>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <div class="panier-container">
        <a href="javascript:history.back()" style="text-decoration:none; color:#4f4a98; font-weight:bold;">← Retour</a>
        <h1>Mon Panier</h1>

        <?php if (empty($_SESSION['panier'])): ?>
            <p style="text-align: center; padding: 20px;">Votre panier est vide.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Produit</th>
                    <th style="text-align: center;">Qté</th>
                    <th>Prix</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($_SESSION['panier'] as $id => $quantite): 
                    $req = $pdo->prepare("SELECT * FROM produits WHERE id_produit = ?");
                    $req->execute([$id]);
                    $p = $req->fetch();
                    if ($p):
                        $sous_total = $p['prix'] * $quantite;
                        $total_general += $sous_total;
                ?>
                    <tr>
                        <td>
                            <img src="<?php echo htmlspecialchars($p['images']); ?>" class="panier-img">
                            <?php echo htmlspecialchars($p['nom']); ?>
                        </td>
                        <td style="text-align: center;"><?php echo $quantite; ?></td>
                        <td><?php echo number_format($p['prix'], 2); ?> €</td>
                        <td><?php echo number_format($sous_total, 2); ?> €</td>
                        <td><a href="panier.php?action=supprimer&id=<?php echo $id; ?>" class="btn-supprimer">Supprimer</a></td>
                    </tr>
                <?php endif; endforeach; ?>
            </table>

            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 20px;">
                <a href="panier.php?action=vider" class="btn-vider">🗑️ Vider le panier</a>
                <div class="total">TOTAL : <?php echo number_format($total_general, 2, '.', ''); ?> €</div>
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- FORMULAIRE ENVOYANT VERS LA PAGE DES COORDONNÉES BANCAIRES -->
                <form action="paiement_detail.php" method="POST" class="payment-section">
                    <h3>Choisissez votre mode de paiement :</h3>
                    
                    <div class="payment-options">
                        <label>
                            <input type="radio" name="moyen_paiement" value="Carte Bancaire" checked>
                            <div class="payment-card">💳 Carte Bancaire</div>
                        </label>
                        
                        <label>
                            <input type="radio" name="moyen_paiement" value="PayPal">
                            <div class="payment-card">🅿️ PayPal</div>
                        </label>

                        <label>
                            <input type="radio" name="moyen_paiement" value="Espèces">
                            <div class="payment-card">💵 Espèces</div>
                        </label>
                    </div>

                    <input type="hidden" name="total_final" value="<?php echo $total_general; ?>">
                    <button type="submit" class="btn-valider">Valider et Payer</button>
                </form>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</main>

<footer class="footer">
    <p>&copy; 2026 DK BOUTIQUE - Tous droits réservés</p>
</footer>

</body>
</html>