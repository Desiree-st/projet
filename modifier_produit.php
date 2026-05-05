<?php
require_once('da.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id_produit = ?");
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
}

if (!$produit) {
    die("Produit non trouvé.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier - <?php echo htmlspecialchars($produit['nom']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Modifier le produit</h2>
    <form action="traitement_modifier.php" method="POST">
        <input type="hidden" name="id_produit" value="<?php echo $produit['id_produit']; ?>">

        <label>Nom :</label><br>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($produit['nom']); ?>"><br>

        <label>Prix :</label><br>
        <input type="number" step="0.01" name="prix" value="<?php echo $produit['prix']; ?>"><br>

        <label>Description :</label><br>
        <textarea name="description"><?php echo htmlspecialchars($produit['description']); ?></textarea><br>

        <label>Image (URL ou chemin) :</label><br>
        <input type="text" name="images" value="<?php echo htmlspecialchars($produit['images']); ?>"><br>

        <button type="submit">Enregistrer les modifications</button>
    </form>
</body>
</html>