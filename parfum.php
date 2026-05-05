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
    <title>Parfums - DK Boutique</title>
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

        /* MENU UTILISATEUR */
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

        /* FIX IMAGES */
        .card-image-container {
            width: 100%; height: 220px;
            background-color: white; border-radius: 10px;
            margin-bottom: 15px; overflow: hidden;
            display: flex; align-items: center; justify-content: center;
        }
        .card-image { width: 100%; height: 100%; object-fit: cover; }

        .price { font-size: 1.3rem; font-weight: bold; color: #ffdd57; display: block; margin: 10px 0; }
        .original-price { text-decoration: line-through; opacity: 0.7; font-size: 0.9rem; margin-left: 10px; }

        .btn-add {
            width: 100%; background: white; color: #4f4a98;
            padding: 12px; border-radius: 8px;
            font-weight: bold; border: none; cursor: pointer;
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
    <h1>Nos Parfums</h1>
    <p>Des fragrances envoûtantes pour toutes les occasions</p>
</section>

<main>
     <a href="javascript:history.back()" class="retour-link">← Retour à la page précédente</a> <br>
    <div class="product-grid">
        
        <div class="card">
            <div class="card-image-container">
                <img src="https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&q=80&w=500" class="card-image" alt="Floral Élégance">
            </div>
            <h3>Floral Élégance</h3>
            <p>Notes de jasmin et de rose.</p>
            <span class="price">49,00€ <span class="original-price">55,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="29">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&q=80&w=500" class="card-image" alt="Oud Mystérieux">
            </div>
            <h3>Oud Mystérieux</h3>
            <p>Bois de santal et d'oud oriental.</p>
            <span class="price">65,00€ <span class="original-price">72,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="30">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://tse3.mm.bing.net/th/id/OIP.ecg9VyoV7MKHwQ2iFzIsbAHaFL?rs=1&pid=ImgDetMain&o=7&rm=3" class="card-image" alt="Fraîcheur d'Été">
            </div>
            <h3>Fraîcheur d'Été</h3>
            <p>Agrumes et menthe fraîche.</p>
            <span class="price">38,00€ <span class="original-price">42,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="31">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://tse4.mm.bing.net/th/id/OIP.y47r9Uy1WwgmKe8Yy3KzBgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" class="card-image" alt="Rose Noire">
            </div>
            <h3>Rose Noire</h3>
            <p>Rose noire et musc profond.</p>
            <span class="price">58,00€ <span class="original-price">65,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="32">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&q=80&w=500" class="card-image" alt="Vanille Dorée">
            </div>
            <h3>Vanille Dorée</h3>
            <p>Vanille bourbon et caramel chaud.</p>
            <span class="price">44,00€ <span class="original-price">50,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="33">
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <div class="card-image-container">
                <img src="https://www.foliecosmetic.com/40062-thickbox_default/l-office-des-parfums-coffret-les-essentiels-musc.jpg" class="card-image" alt="Coffret Prestige">
            </div>
            <h3>Coffret Prestige</h3>
            <p>3 fragrances emblématiques.</p>
            <span class="price">89,00€ <span class="original-price">110,00€</span></span>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="34">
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