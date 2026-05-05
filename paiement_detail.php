<?php
session_start();
$moyen = $_POST['moyen_paiement'] ?? 'Carte Bancaire';
$total = $_POST['total_final'] ?? 0;

// Si c'est "Espèces", on peut sauter cette page et aller direct à la confirmation
if ($moyen == "Espèces (Retrait)") {
    header("Location: confirmation.php?moyen=especes&total=$total");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement Sécurisé - DK Boutique</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .payment-card-form { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; }
        h2 { color: #4f4a98; text-align: center; margin-bottom: 20px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-size: 0.9rem; color: #666; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
        .row { display: flex; gap: 10px; }
        .btn-pay { width: 100%; padding: 15px; background: #4f4a98; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .secure-notice { font-size: 0.75rem; color: #888; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>

<div class="payment-card-form">
    <h2>Paiement par <?php echo htmlspecialchars($moyen); ?></h2>
    <p style="text-align: center; font-weight: bold;">Montant : <?php echo number_format($total, 2); ?> €</p>
    
    <form action="confirmation.php" method="POST">
        <input type="hidden" name="moyen_paiement" value="<?php echo $moyen; ?>">
        <input type="hidden" name="total_final" value="<?php echo $total; ?>">

        <div class="input-group">
            <label>Nom sur la carte</label>
            <input type="text" placeholder="Mlle DESIREE" required>
        </div>

        <div class="input-group">
            <label>Numéro de carte</label>
            <input type="text" placeholder="4242 4242 4242 4242" maxlength="16" required>
        </div>

        <div class="row">
            <div class="input-group" style="flex: 2;">
                <label>Expiration</label>
                <input type="text" placeholder="MM/AA" maxlength="5" required>
            </div>
            <div class="input-group" style="flex: 1;">
                <label>CVC</label>
                <input type="text" placeholder="123" maxlength="3" required>
            </div>
        </div>

        <button type="submit" class="btn-pay">PAYER MAINTENANT</button>
    </form>
    
    <p class="secure-notice">🔒 Connexion sécurisée SSL. Vos données sont chiffrées.</p>
</div>

</body>
</html>