<?php 
session_start(); 
require_once('da.php'); 

// --- LOGIQUE DU PANIER ---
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
    <title>Maquillage - DK Boutique</title>
    <style>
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

        /* MENU UTILISATEUR DROPDOWN */
        .user-dropdown { position: relative; display: flex; align-items: center; }
        .avatar-circle {
            width: 38px; height: 38px; background-color: #673ab7; color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; cursor: pointer;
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
        .welcome-text { text-align: center; margin-bottom: 15px; }
        .btn-logout-google {
            display: block; background-color: #1f1f1f; color: #ff5252; text-align: center;
            padding: 10px; text-decoration: none; border-radius: 10px;
        }

        .banniere {
            height: 300px;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            display: flex; flex-direction: column; justify-content: center;
            align-items: center; text-align: center; color: white;
        }

        main { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        .product-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 25px; }

        .card {
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            border-radius: 15px; width: 320px; text-align: center; padding: 20px; color: #fff;
            transition: transform 0.3s ease;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .card:hover { transform: scale(1.03); }

        /* --- FORCE LES IMAGES À RESTER DANS LE CADRE --- */
        .card-image-container {
            width: 100%;
            height: 220px; /* Hauteur fixe pour l'espace image */
            background-color: white;
            border-radius: 10px;
            margin-bottom: 15px;
            overflow: hidden; /* Coupe tout ce qui dépasse */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Remplit l'espace sans déformer, même si l'image est géante */
        }

        .price { font-size: 1.3rem; font-weight: bold; color: #ffdd57; display: block; margin: 10px 0; }
        .original-price { text-decoration: line-through; opacity: 0.7; font-size: 0.9rem; margin-left: 10px; }

        .btn-add {
            width: 100%; background: white; color: #4f4a98;
            padding: 12px; border-radius: 8px;
            font-weight: bold; border: none; cursor: pointer;
            transition: 0.2s;
        }
        .btn-add:hover { background: #f0f0f0; }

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
                        <div class="avatar-large"><?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?></div>
                        <h3 class="welcome-text">Bonjour, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h3>
                        <a href="panier.php" class="btn-manage">Gérer votre compte</a>
                        <a href="deconnexion.php" class="btn-logout-google">➔ Se déconnecter</a>
                    </div>
                </li>
            <?php else: ?>
                <li><a href="formulaire.php">Connexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<section class="banniere">
    <h1>Notre Maquillage</h1>
    <p>Sublimez votre beauté avec notre sélection exclusive</p>
</section>
 
<main>
    <a href="javascript:history.back()" class="retour-link">← Retour à la page précédente</a> <br>
    <div class="product-grid">
        
        <div class="card">
            <div class="card-image-container">
                <img src="https://www.byrdie.com/thmb/A6iWEwVDpF6NYc1Uvcs2UOIk2fk=/700x700/filters:no_upscale():max_bytes(150000):strip_icc()/cdn.cliqueinc.com__cache__posts__268832__smokey-eye-palettes-268832-1538120102577-main.700x0c-51363247657240a5a0e8e8b360ec1792.png" class="card-image">
            </div>
            <h3>Palette Smoky Eyes</h3>
            <p>12 teintes haute pigmentation.</p>
            <span class="price">32,00€ <span class="original-price">38,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="23">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="../image/rouge.jpg" class="card-image">
            </div>
            <h3>Rouge à Lèvres Mat</h3>
            <p>Tenue longue durée, fini velouté.</p>
            <span class="price">24,90€ <span class="original-price">32,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="24">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="../image/palette.avif" class="card-image">
            </div>
            <h3>Fond de Teint Longue Tenue</h3>
            <p>Teint parfait toute la journée.</p>
            <span class="price">29,00€ <span class="original-price">35,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="25">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://sdcdn.io/el/el_sku_WGHW01_3000x3000_0G.jpg" class="card-image">
            </div>
            <h3>Mascara Volume Extrême</h3>
            <p>Allonge et volumise les cils.</p>
            <span class="price">18,00€ <span class="original-price">22,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="26">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://products.dm-static.com/images/f_auto,q_auto,c_fit,h_1200,w_1200/v1747609604/assets/pas/images/7dcd8280-6ac1-4267-a1ef-92656978754e/l-oreal-paris-blush-perfect-match-bonne-mine-165-rose" class="card-image">
            </div>
            <h3>Blush Bonne Mine</h3>
            <p>Teinte rosée naturelle.</p>
            <span class="price">16,00€ <span class="original-price">20,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="27">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEhS-q0fj_KsoYhlXe6hvfDbroV8oQkHqAxLehH4PEc78gG0fPZ8KkjpVRltVGcS5tPQFbjvM8q6_2IvE41wOeW9jnr8I0CzieHPVfUB8oC38oiPBNbwS2kxNOyAVtDCop0P-b7646RL9ANL996V0wj7JNk1fODLs6YaJvGzqpbqcw7v9ErY4a4pGf9cLA/s1600/SKU-04-Type-A.jpg" class="card-image">
            </div>
            <h3>Coffret Maquillage Complet</h3>
            <p>Tout l'essentiel dans un kit.</p>
            <span class="price">75,00€ <span class="original-price">90,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="28">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

    </div>
</main>

<footer class="footer">
    <p>&copy; 2026 DK BOUTIQUE - Tous droits réservés</p>
</footer>

</body>
</html>