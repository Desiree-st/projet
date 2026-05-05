<?php 
session_start(); 
require_once('da.php'); 

// --- LOGIQUE DE SUPPRESSION ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id_produit = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit();
}

// --- LOGIQUE D'AJOUT ---
if (isset($_POST['add_article'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $image_url = $_POST['image_url']; 

    if (!empty($nom) && !empty($image_url)) {
        $stmt = $pdo->prepare("INSERT INTO produits (nom, prix, images) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prix, $image_url]);
        header("Location: admin.php"); 
        exit();
    }
}

// --- RÉCUPÉRATION DES PRODUITS ---
$query = $pdo->query("SELECT * FROM produits ORDER BY id_produit DESC");
$articles = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>DK BOUTIQUE - Espace Administrateur</title>
    <style>
        * { padding: 0; margin: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: aliceblue; }
        header { display: flex; justify-content: space-between; align-items: center; padding: 1rem 2rem; color: white; background: linear-gradient(135deg, #4f4a98, #bd3fa0); }
        
        .admin-container { max-width: 1100px; margin: 40px auto; padding: 20px; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { color: #4f4a98; margin-bottom: 20px; border-bottom: 2px solid #bd3fa0; padding-bottom: 10px; }
        
        .form-add { display: grid; grid-template-columns: 1fr 1fr 2fr auto; gap: 15px; margin-bottom: 40px; background: #f9f9f9; padding: 20px; border-radius: 10px; align-items: end; }
        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 0.85rem; font-weight: bold; color: #555; }
        .form-group input { padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 0.9rem; }
        .btn-save { background: #4f4a98; color: white; border: none; padding: 10px 25px; border-radius: 5px; cursor: pointer; height: 42px; font-weight: bold; transition: 0.3s; }
        .btn-save:hover { background: #bd3fa0; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #4f4a98; color: white; padding: 15px; text-align: left; font-size: 0.9rem; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tr:hover { background-color: #fcfcfc; }
        
        .img-preview { width: 70px; height: 70px; object-fit: cover; border-radius: 8px; background: #eee; border: 1px solid #ddd; }
        
        .actions { display: flex; gap: 15px; }
        .btn-edit { background-color: #4f4a98; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.85rem; transition: 0.3s; }
        .btn-edit:hover { background-color: #bd3fa0; }
        .btn-delete { color: #ff5252; text-decoration: none; font-weight: bold; font-size: 0.85rem; align-self: center; }
        .btn-delete:hover { text-decoration: underline; }
    </style>
</head>
<body>

<header>
    <h1>DK ADMIN</h1>
    <a href="index.php" style="color:white; text-decoration:none; font-weight:bold;">⬅ Retour au site</a>
</header>

<div class="admin-container">
    <h2>Ajouter un nouveau produit</h2>
    <form class="form-add" method="POST">
        <div class="form-group">
            <label>Nom du produit</label>
            <input type="text" name="nom" placeholder="Ex: Sérum Éclat" required>
        </div>
        <div class="form-group">
            <label>Prix (€)</label>
            <input type="number" step="0.01" name="prix" placeholder="0.00" required>
        </div>
        <div class="form-group">
            <label>URL de l'image</label>
            <input type="text" name="image_url" placeholder="image/votre_image.jpg" required>
        </div>
        <button type="submit" name="add_article" class="btn-save">Ajouter</button>
    </form>

    <h2>Inventaire des produits</h2>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article): ?>
            <tr>
                <td>
                    <img src="<?php echo htmlspecialchars($article['images'] ?? ''); ?>" 
                         alt="Produit" 
                         class="img-preview"
                         onerror="this.src='https://via.placeholder.com/70?text=Erreur';">
                </td>
                <td><strong><?php echo htmlspecialchars($article['nom']); ?></strong></td>
                <td><?php echo number_format($article['prix'], 2, ',', ' '); ?> €</td>
                <td class="actions">
                    <!-- Utilise bien modifier_produit.php ici -->
                    <a href="modifier_produit.php?id=<?php echo $article['id_produit']; ?>" class="btn-edit">Modifier</a>
                    
                    <a href="admin.php?delete=<?php echo $article['id_produit']; ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>