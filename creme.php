<?php 
session_start(); 
require_once('da.php'); // Connexion à ta base de données

// --- 1. LOGIQUE DU PANIER ---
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
    <title>Douceur de Nuit - DK Boutique</title>
    <style>
        /* --- STYLE RECOPIÉ ET ADAPTÉ --- */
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

        .banniere {
            height: 350px;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            display: flex; flex-direction: column; justify-content: center;
            align-items: center; text-align: center; color: white;
        }
        .banniere h1 { font-size: 3rem; margin-bottom: 1rem; }
        main { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        .partie1, .partie2 { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; padding: 20px 0; }

        .card {
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            width: 300px; text-align: center; padding: 20px; color: #fff;
            transition: transform 0.3s ease;
        }
        .card:hover { transform: scale(1.05); }
        .card-image { border-radius: 10px; width: 100%; height: 200px; object-fit: cover; background: white; margin-bottom: 15px; }
        .price { font-size: 1.2rem; font-weight: bold; color: #ffdd57; }
        .original-price { text-decoration: line-through; opacity: 0.7; margin-left: 8px; font-size: 0.9rem; }

        .btn-add {
            display: block; width: 100%; background: white; color: #4f4a98;
            padding: 10px; margin-top: 15px; border-radius: 8px;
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
                        <p class="dropdown-email"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                        <div class="avatar-large"><?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?></div>
                        <h3 class="welcome-text">Bonjour, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h3>
                        <a href="panier.php" class="btn-manage">Gérer votre compte</a>
                        <div style="border-top: 1px solid #3c4043; padding-top: 10px;">
                            <a href="deconnexion.php" class="btn-logout-google">➔ Se déconnecter</a>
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
    <h1>Douceur de Nuit</h1>
    <p>Réveillez-vous avec une peau régénérée et reposée</p>
</section>
 
<main>
    <a href="javascript:history.back()" class="retour-link">← Retour à la page précédente</a> <br>
    <section class="partie1">
        <div class="card">
            <img src="https://th.bing.com/th/id/OIP.e5KHD3PHmqg6fDglz3NrgQHaHa?w=226&h=220&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" class="card-image">
            <h3>Crème Riche Régénérante</h3>
            <p>Nourrit intensément les peaux sèches.</p>
            <div class="product-price"><span class="price">22,00€</span> <span class="original-price">28,00€</span></div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="11"> 
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <img src="https://th.bing.com/th/id/OIP.ZrTCqaamocio6pu42BoLBwHaHa?w=190&h=190&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" class="card-image">
            <h3>Soin Nuit Détox</h3>
            <p>Élimine les toxines pour un teint frais.</p>
            <div class="product-price"><span class="price">19,50€</span> <span class="original-price">21,5€</span></div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="12"> 
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <img src="https://th.bing.com/th/id/OIP.Fch0f4wFp7yQC8rZx228hgHaHa?w=199&h=199&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" class="card-image">
            <h3>Masque Nuit Anti-Âge</h3>
            <p>Lisse les ridules et raffermit les traits.</p>
            <div class="product-price"><span class="price">26,00€</span> <span class="original-price">32,00€</span></div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="13"> 
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>
    </section>

    <section class="partie2">
        <div class="card">
            <img src="https://www.laboratoire-neutraderm.com/wp-content/uploads/2022/11/NEM-ambiance-686024-686025-interieur-1E4A6189-1080x1080px.jpg" class="card-image">
            <h3>Baume Apaisant Lavande</h3>
            <p>Aide à la relaxation (huiles essentielles).</p>
            <div class="product-price"><span class="price">18,00€</span><span class="original-price">22,00€</span></div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="14"> 
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <img src="https://cdn.compagnie-des-sens.fr/boutique/17312-thickbox_default/pranarom-cicarom-baume-reparateur-bio.jpg" class="card-image">
            <h3>Gel-Crème Hydratant</h3>
            <p>Texture légère sans effet gras très éfficace.</p>
            <div class="product-price"><span class="price">21,00€</span><span class="original-price">25,00€</span></div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="15"> 
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>

        <div class="card">
            <img src="https://www.beaute3d.com/7898/baija-huile-de-nuit-visage-framboise.jpg" class="card-image">
            <h3>Huile de Nuit Précieuse</h3>
            <p>Mélange d'huiles rares pour un éclat velouté. </p>
            <div class="product-price"><span class="price">35,00€</span> <span class="original-price">40,00€</span></div>
            <form action="ajouter_panier.php" method="POST">
                <input type="hidden" name="id_produit" value="16"> 
                <button type="submit" class="btn-add">Ajouter au Panier</button>
            </form>
        </div>
    </section>
</main>

<footer class="footer">
    <p>&copy; 2026 DK BOUTIQUE - Tous droits réservés</p>
</footer>

</body>
</html>