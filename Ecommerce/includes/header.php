
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIHAM STORE</title>
    <link rel="stylesheet" href="/Ecommerce/assets/css/style.css">
</head>
<body>

<header class="header">
    <a href="/Ecommerce/index.php" class="logo">SIHAM<span>STORE.</span></a>

    <nav>
        <a href="/Ecommerce/index.php">Accueil</a>
        <a href="/Ecommerce/pages/products.php">Produits</a>
        <a href="/Ecommerce/pages/cart.php">Panier</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="welcome">
                Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?>
            </span>
            <a href="/Ecommerce/pages/checkout.php">Commander</a>
            <a href="/Ecommerce/pages/login.php?action=logout">Déconnexion</a>
        <?php else: ?>
            <a href="/Ecommerce/pages/login.php">Connexion</a>
            <a href="/Ecommerce/pages/register.php">Inscription</a>
        <?php endif; ?>
    </nav>
</header>

<main>
