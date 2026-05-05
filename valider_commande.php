<?php
session_start();
include 'da.php';

if (!isset($_SESSION['user_id'])) { header('Location: formulaire.php'); exit(); }

$id_user = $_SESSION['user_id'];

// 1. On récupère le total
$stmt = $pdo->prepare("SELECT SUM(p.prix * pa.quantite) as total FROM panier pa JOIN produits p ON pa.id_produit = p.id_produit WHERE pa.id_user = ?");
$stmt->execute([$id_user]);
$total = $stmt->fetch()['total'];

if ($total > 0) {
    // 2. Créer la commande
    $insCmd = $pdo->prepare("INSERT INTO commandes (id_user, total_ttc) VALUES (?, ?)");
    $insCmd->execute([$id_user, $total]);
    $id_commande = $pdo->lastInsertId();

    // 3. Copier les détails (produits achetés)
    $insDet = $pdo->prepare("INSERT INTO details_commandes (id_commande, id_produit, quantite, prix_unitaire_moment_achat)
                             SELECT ?, pa.id_produit, pa.quantite, p.prix 
                             FROM panier pa JOIN produits p ON pa.id_produit = p.id_produit 
                             WHERE pa.id_user = ?");
    $insDet->execute([$id_commande, $id_user]);

    // 4. Vider le panier
    $del = $pdo->prepare("DELETE FROM panier WHERE id_user = ?");
    $del->execute([$id_user]);

    echo "<script>alert('Commande validée !'); window.location.href='index.php';</script>";
}
?>