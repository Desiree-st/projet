<?php 
session_start(); 
require_once('da.php'); 

// --- CALCUL DU NOMBRE D'ARTICLES POUR LE PANIER ---
$nb_articles = 0;
if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $quantite) {
        $nb_articles += $quantite;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DK BOUTIQUE - Accueil</title>
    <style>
        /* --- STYLE RECOPIÉ DE LA PAGE MODÈLE --- */
        * { padding: 0; margin: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; background-color: aliceblue; }
        
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 2rem; color: white;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
        }

        header nav ul { display: flex; list-style: none; align-items: center; }
        header nav ul li { margin: 0 20px; }
        header nav ul li a { text-decoration: none; color: white; font-size: 18px; font-weight: bold; }

        /* --- CSS DU MENU GOOGLE --- */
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
        
        .avatar-large {
            width: 60px; height: 60px; background-color: #673ab7; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin: 10px auto;
        }

        .dropdown-email { color: #bdc1c6; font-size: 0.85rem; margin-bottom: 10px; text-align: center; }
        .welcome-text { text-align: center; margin-bottom: 15px; }
        
        .btn-manage {
            display: block; border: 1px solid #5f6368; color: #e8eaed; text-align: center;
            text-decoration: none; padding: 8px; border-radius: 20px; font-size: 0.85rem; margin-bottom: 15px;
        }

        .btn-logout-google {
            display: block; background-color: #1f1f1f; color: #ff5252; text-align: center;
            padding: 10px; text-decoration: none; border-radius: 10px; font-size: 0.9rem;
        }

        /* --- FIN DU STYLE --- */
        .banniere {
            height: 350px;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            display: flex; flex-direction: column; justify-content: center;
            align-items: center; text-align: center; color: white;
        }

        .banniere h1 { font-size: 3rem; margin-bottom: 1rem; text-transform: uppercase; }

        main { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }

        .product-grid {
            display: flex; flex-wrap: wrap; justify-content: center;
            gap: 20px; padding: 20px 0;
        }

        .card {
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            width: 300px; text-align: center; padding: 20px; color: #fff;
            transition: transform 0.3s ease;
        }
        .card:hover { transform: scale(1.05); }

        .card-image {
            border-radius: 10px; width: 100%; height: 200px;
            object-fit: cover; background: white; margin-bottom: 15px;
        }

        .price { font-size: 1.2rem; font-weight: bold; color: #ffdd57; display: block; margin: 10px 0; }

        .btn-add {
            display: block; width: 100%; background: white; color: #4f4a98;
            padding: 10px; margin-top: 15px; border-radius: 8px;
            text-decoration: none; font-weight: bold; border: none; cursor: pointer;
        }

        .footer {
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            padding: 2rem 0; text-align: center; color: white; margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <img src="../image/téléchargé (1).jpg" height="50px" alt="Logo">
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="routine.php">Routine</a></li>
            <li>
                <a href="panier.php" style="display: flex; align-items: center; gap: 8px;">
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
                    <div class="avatar-circle">
                        <?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?>
                    </div>
                    
                    <div class="dropdown-content">
                        <div class="dropdown-header">
                            <p class="dropdown-email"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                            <div class="avatar-large">
                                <?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?>
                            </div>
                            <h3 class="welcome-text">Bonjour, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h3>
                            <a href="profil.php" class="btn-manage">Gérer votre compte</a>
                        </div>
                        
                        <div style="border-top: 1px solid #3c4043; padding-top: 10px;">
                            <a href="deconnexion.php" class="btn-logout-google">
                                ➔ Se déconnecter
                            </a>
                        </div>
                    </div>
                </li>
            <?php else: ?>
                <li><a href="formulaire.php">Connexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<section class="banniere">
    <h1>DK BOUTIQUE</h1>
    <p>Le meilleur de la beauté et des soins de visage</p>
</section>

<main>
    <div class="product-grid">
        <div class="card">
            <img src="../image/images (1).jpg" class="card-image" alt="Sérum">
            <h3>Sérum Éclat Vitamine C</h3>
            <span class="price">À partir de 24.90 €</span>
            <a href="soin.php" class="btn-add">Voir la gamme</a>
        </div>

        <div class="card">
            <img src="../image/téléchargé (2).jpg" class="card-image" alt="Crème">
            <h3>Crème de Nuit Régénérante</h3>
            <span class="price">À partir de 19.00 €</span>
            <a href="creme.php" class="btn-add">Voir la gamme</a>
        </div>

        <div class="card">
            <img src="../image/images.jpg" class="card-image" alt="Gel">
            <h3>Gel Nettoyant Doux</h3>
            <span class="price">À partir de 12.50 €</span>
            <a href="gel.php" class="btn-add">Voir la gamme</a>
        </div>

        <div class="card">
            <img src="../image/rouge.jpg" class="card-image" alt="Maquillage">
            <h3>Maquillage Teint</h3>
            <span class="price">À partir de 15.00 €</span>
            <a href="maquillage.php" class="btn-add">Voir la gamme</a>
        </div>

        <div class="card">
            <img src="../image/téléchargé.jpg" class="card-image" alt="Parfums">
            <h3>Nos Parfums</h3>
            <span class="price">À partir de 45.00 €</span>
            <a href="parfum.php" class="btn-add">Voir la gamme</a>
        </div>
    </div>
</main>

<footer class="footer">
    <p>&copy; 2026 DK BOUTIQUE - Tous droits réservés</p>
    <p>Expert en beauté et soins dermatologiques</p>
</footer>

</body>
</html>