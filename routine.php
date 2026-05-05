<?php 
session_start(); 
require_once('da.php'); 

// --- CALCUL DU NOMBRE D'ARTICLES POUR LE PANIER ---
$nb_articles = 0;
if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $quantite) {
        $nb_articles += (int)$quantite;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kits Soins Visage - DK Boutique</title>
    <style>
        /* Style de base */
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

        /* --- STYLE DU LIEN PANIER --- */
        header nav ul li a[href="panier.php"] {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 8px 15px;
            border-radius: 25px;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        header nav ul li a[href="panier.php"]:hover {
            background-color: white;
            color: #bd3fa0;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        header nav ul li a span {
            background: #ffdd57 !important;
            color: #4f4a98 !important;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        /* --- CSS POUR LE MENU DÉROULANT --- */
        .user-dropdown { position: relative; display: flex; align-items: center; cursor: pointer; }
        .avatar-circle {
            width: 38px; height: 38px; background-color: #673ab7; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; transition: 0.3s;
        }
        .dropdown-content {
            display: none; position: absolute; top: 50px; right: 0;
            background-color: #2d2d2d; color: white; min-width: 280px;
            border-radius: 20px; padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); z-index: 1000;
        }
        .user-dropdown:hover .dropdown-content { display: block; }
        .avatar-large {
            width: 60px; height: 60px; background-color: #673ab7; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin: 10px auto;
        }
        .dropdown-email { color: #bdc1c6; font-size: 0.85rem; margin-bottom: 10px; text-align: center; }
        .welcome-text { text-align: center; margin-bottom: 15px; font-size: 1.1rem; }
        .btn-manage {
            display: block; border: 1px solid #5f6368; color: #e8eaed; text-align: center;
            text-decoration: none; padding: 8px; border-radius: 20px; font-size: 0.85rem; margin-bottom: 15px;
        }
        .btn-logout-google {
            display: block; background-color: #1f1f1f; color: #ff5252; text-align: center;
            padding: 10px; text-decoration: none; border-radius: 10px; font-size: 0.9rem;
        }

        /* --- CARTES ET BANNIÈRE --- */
        .banniere {
            height: 350px; background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            display: flex; flex-direction: column; justify-content: center;
            align-items: center; text-align: center; color: white;
        }
        .banniere h1 { font-size: 3rem; margin-bottom: 1rem; }

        main { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }

        .partie1, .partie2 { 
            display: flex; flex-wrap: wrap; justify-content: center; 
            gap: 20px; padding: 20px 0; align-items: stretch; 
        }

        .card {
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            width: 350px; padding: 20px; color: #fff;
            transition: transform 0.3s ease;
            display: flex; flex-direction: column; text-align: center;
        }
        .card:hover { transform: scale(1.05); }

        .card-image {
            border-radius: 10px; width: 100%; height: 220px;
            object-fit: cover; background: white; margin-bottom: 15px;
        }

        .card-title {
            min-height: 60px; display: flex; align-items: center; justify-content: center;
        }

        .kit-list {
            font-size: 0.85rem; background: rgba(255, 255, 255, 0.1);
            margin: 10px 0; padding: 15px; border-radius: 8px; text-align: left;
            flex-grow: 1; /* Remplit l'espace pour que toutes les listes aient la même taille */
            min-height: 150px;
        }

        .product-price { margin-top: auto; padding: 10px 0; }
        .price { font-size: 1.4rem; font-weight: bold; color: #ffdd57; }
        .original-price { text-decoration: line-through; opacity: 0.7; margin-left: 8px; font-size: 1rem; }

        .btn-add {
            display: block; width: 100%; background: white; color: #4f4a98;
            padding: 12px; margin-top: 10px; border-radius: 8px;
            text-decoration: none; font-weight: bold; border: none; cursor: pointer;
        }

        .retour-link {
            text-decoration: none;
            color: #4f4a98;
            font-size: 0.9rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
        }
        .retour-link:hover { text-decoration: underline; }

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
                <a href="panier.php">
                    Panier 
                    <?php if ($nb_articles > 0): ?>
                        <span><?php echo $nb_articles; ?></span>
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
                            <a href="panier.php" class="btn-manage">Gérer votre compte</a>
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
    <h1>Nos Kits Soins Complets</h1>
    <p>Tout ce dont votre peau a besoin dans un seul coffret</p>
</section>

<main>
     <a href="javascript:history.back()" class="retour-link">← Retour à la page précédente</a> <br>

    <section class="partie1">
        <div class="card">
            <img src="https://tse4.mm.bing.net/th/id/OIP.XQhQolHqI8JUL7vmfg_vDAHaKr?pid=ImgDet&w=184&h=265&c=7&dpr=1,3&o=7&rm=3" class="card-image">
            <h3 class="card-title">Kit Éclat Rubis (5 produits)</h3>
            <div class="kit-list">
                • 1 Gelée Nettoyante (150ml)<br>
                • 1 Sérum Élixir Rouge (30ml)<br>
                • 1 Crème Velours (50ml)<br>
                • 1 Masque Éclat (50ml)<br>
                • 1 Trousse DK Boutique offerte
            </div>
            <div class="product-price">
                <span class="price">79,00€</span>
                <span class="original-price">115,00€</span>
            </div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="9"> 
                <button type="submit" class="btn-add">Acheter le Kit</button>
            </form>
        </div>

        <div class="card">
            <img src="https://tse3.mm.bing.net/th/id/OIP.kjY927mc5HtPFjcxQcAXTgHaHa?pid=ImgDet&w=184&h=184&c=7&dpr=1,3&o=7&rm=3" class="card-image">
            <h3 class="card-title">Coffret Vitamin Power (4 produits)</h3>
            <div class="kit-list">
                • 1 Mousse Nettoyante Vit-C<br>
                • 1 Sérum Concentré 20%<br>
                • 1 Crème Illuminatrice<br>
                • 1 Soin Contour des yeux
            </div>
            <div class="product-price">
                <span class="price">55,00€</span>
                <span class="original-price">74,00€</span>
            </div>
             <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="10"> 
                <button type="submit" class="btn-add">Acheter le Kit</button>
            </form>
        </div>
    </section>

    <section class="partie2">
        <div class="card">
            <img src="https://www.endro-cosmetiques.com/cdn/shop/files/routine-visage-anti-age-nuit-endro-cosmetiques-764638.webp?v=1727937955" class="card-image">
            <h3 class="card-title">Duo Nuit Intense (2 produits)</h3>
            <div class="kit-list">
                • 1 Crème Riche Régénérante<br>
                • 1 Huile de Nuit Précieuse
            </div>
            <div class="product-price">
                <span class="price">45,00€</span>
                <span class="original-price">57,00€</span>
            </div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="7"> 
                <button type="submit" class="btn-add">Acheter le Kit</button>
            </form>
        </div>

        <div class="card">
            <img src="https://tse2.mm.bing.net/th/id/OIP.DBR3W-x7M4SMOEiAKLxbvQAAAA?pid=ImgDet&w=150&h=150&c=7&dpr=1,3&o=7&rm=3" class="card-image">
            <h3 class="card-title">Kit Voyage Essentiel</h3>
            <div class="kit-list">
                • 1 Gel Nettoyant (30ml)<br>
                • 1 Crème de Jour (15ml)<br>
                • 1 Eau Micellaire (50ml)
            </div>
            <div class="product-price">
                <span class="price">25,00€</span>
                <span class="original-price">37,00€</span>
            </div>
             <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="8"> 
                <button type="submit" class="btn-add">Acheter le Kit</button>
            </form>
        </div>
    </section>
</main>

<footer class="footer">
    <p>&copy; 2026 DK BOUTIQUE - Experts en Routine Beauté</p>
    <p>Nous sommes le : <?php echo date('d/m/Y'); ?></p>
</footer>

</body>
</html>