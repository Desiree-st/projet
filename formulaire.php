<?php 
session_start(); 
require_once('da.php'); 

// --- CALCUL DU NOMBRE D'ARTICLES (Pour le badge Panier) ---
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
    <title>Commentaires - DK Boutique</title>
    <style>
        /* --- RESET ET BASES --- */
        * { padding: 0; margin: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; background-color: aliceblue; }
        
        /* --- HEADER ALIGNÉ --- */
        header {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            padding: 0 2rem; 
            color: white;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            height: 80px;
        }

        .logo a { text-decoration: none; display: block; }
        .logo img { display: block; border-radius: 5px; }

        header nav ul { 
            display: flex; 
            list-style: none; 
            align-items: center; 
        }
        header nav ul li { margin-left: 25px; }
        header nav ul li a { 
            text-decoration: none; 
            color: white; 
            font-size: 16px; 
            font-weight: bold; 
        }

        /* --- MENU UTILISATEUR GOOGLE --- */
        .user-dropdown { position: relative; z-index: 1000; }
        
        .avatar-circle {
            width: 40px; height: 40px; 
            background-color: #673ab7; color: white;
            border-radius: 50%; display: flex; 
            align-items: center; justify-content: center;
            font-weight: bold; cursor: pointer; 
            border: 2px solid rgba(255,255,255,0.3);
        }

        .dropdown-content {
            display: none; position: absolute; 
            top: 55px; right: 0;
            background-color: #2d2d2d; color: white; 
            min-width: 280px; border-radius: 20px; 
            padding: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .user-dropdown:hover .dropdown-content { display: block; }
        
        .avatar-large {
            width: 60px; height: 60px; 
            background-color: #673ab7; border-radius: 50%; 
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; margin: 10px auto;
        }

        .dropdown-email { color: #bdc1c6; font-size: 0.85rem; margin-bottom: 10px; text-align: center; }
        .welcome-text { text-align: center; margin-bottom: 15px; font-size: 1.1rem; }
        
        .btn-manage {
            display: block; border: 1px solid #5f6368; color: #e8eaed; 
            text-align: center; text-decoration: none; 
            padding: 8px; border-radius: 20px; font-size: 0.85rem; margin-bottom: 15px;
        }

        .btn-logout-google {
            display: block; background-color: #1f1f1f; color: #ff5252; 
            text-align: center; padding: 10px; text-decoration: none; 
            border-radius: 10px; font-size: 0.9rem;
        }

        /* --- CONTENU --- */
        .banniere {
            height: 250px;
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            display: flex; flex-direction: column; justify-content: center;
            align-items: center; text-align: center; color: white;
        }

        main { max-width: 800px; margin: 40px auto; padding: 0 20px; }

        .form-container {
            background: white; padding: 30px; border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-add {
            display: block; width: 100%; background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            color: white; padding: 12px; margin-top: 15px; border-radius: 8px;
            font-weight: bold; border: none; cursor: pointer; text-align: center;
        }

        .btn-outline { background: white; color: #4f4a98; border: 1px solid #4f4a98; }

        input, textarea {
            width: 100%; padding: 12px; margin: 10px 0;
            border: 1px solid #ddd; border-radius: 8px; font-family: inherit;
        }

        .success-msg {
            color: #27ae60; background: #eafaf1; padding: 15px;
            border-radius: 8px; text-align: center; margin-bottom: 20px;
            border: 1px solid #2ecc71;
        }

        .footer {
            background: linear-gradient(135deg, #4f4a98, #bd3fa0);
            padding: 2rem 0; text-align: center; color: white; margin-top: 40px;
        }
    </style>
</head>
<body>

<?php
// Message d'alerte si redirection depuis le panier
if (isset($_GET['message']) && $_GET['message'] == 'login_required') {
    echo '<div style="background-color: #ffebee; color: #c62828; padding: 15px; text-align: center; border-bottom: 1px solid #ef9a9a;">
            <strong>Attention :</strong> Vous devez être connecté pour finaliser votre commande.
          </div>';
}
?>

<header>
    <div class="logo">
        <a href="index.php">
            <img src="../image/téléchargé (1).jpg" height="50px" alt="Logo">
        </a>
    </div>

    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="routine.php">Routine</a></li>
            <li>
                <a href="panier.php" style="display: flex; align-items: center; gap: 8px;">
                    Panier 
                    <?php if ($nb_articles > 0): ?>
                        <span style="background: white; color: #bd3fa0; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;">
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
                        <div class="avatar-large">
                            <?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?>
                        </div>
                        <h3 class="welcome-text">Bonjour, <?php echo htmlspecialchars($_SESSION['prenom']); ?> !</h3>
                        <a href="profil.php" class="btn-manage">Gérer votre compte</a>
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
    <h1>Espace Communauté</h1>
    <p>Partagez votre avis sur nos routines de soin</p>
</section>

<main>
    <div class="form-container">
        <?php if(isset($_GET['post']) && $_GET['post'] == 'success'): ?>
            <div class="success-msg">Votre commentaire a été publié avec succès !</div>
        <?php endif; ?>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <div id="choix-auth" style="text-align:center;">
                <h2 style="margin-bottom:15px; color:#4f4a98;">Laisser un avis</h2>
                <p style="margin-bottom:20px;">Rejoignez la communauté DK Boutique !</p>
                <button onclick="afficher('login')" class="btn-add">J'ai déjà un compte</button>
                <button onclick="afficher('reg')" class="btn-add btn-outline">Créer un compte</button>
            </div>

            <form id="form-login" action="auth.php" method="POST" style="display:none;">
                <h2 style="text-align:center; color:#4f4a98;">Connexion</h2>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit" name="action" value="login" class="btn-add">Se connecter</button>
                <button type="button" onclick="location.reload()" class="btn-add btn-outline">Retour</button>
            </form>

            <form id="form-reg" action="auth.php" method="POST" style="display:none;">
                <h2 style="text-align:center; color:#4f4a98;">Inscription</h2>
                <input type="text" name="nom" placeholder="Nom" required>
                <input type="text" name="prenom" placeholder="Prénom" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mot de passe" required>
                <button type="submit" name="action" value="register" class="btn-add">S'inscrire</button>
                <button type="button" onclick="location.reload()" class="btn-add btn-outline">Retour</button>
            </form>

        <?php else: ?>
            <h2 style="text-align:center; margin-bottom:15px; color:#4f4a98;">Votre avis nous intéresse</h2>
            <form action="commentaire.php" method="POST">
                <textarea name="message" rows="5" placeholder="Que pensez-vous de nos produits ?" required></textarea>
                <button type="submit" class="btn-add">Publier mon avis</button>
            </form>
        <?php endif; ?>
    </div>
</main>

<footer class="footer">
    <p>&copy; 2026 DK BOUTIQUE - Tous droits réservés</p>
</footer>

<script>
function afficher(id) {
    document.getElementById('choix-auth').style.display = 'none';
    document.getElementById('form-' + id).style.display = 'block';
}
</script>

</body>
</html>