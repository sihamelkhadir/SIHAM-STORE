
<?php
session_start();
require_once "config/database.php";

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
$products = $stmt->fetchAll();

include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <span class="subtitle">BIENVENUE CHEZ SIHAM STORE</span>
        <h1>Découvrez votre prochain coup de cœur.</h1>
        <p>Une sélection de produits élégants, modernes et accessibles.</p>
        <a href="pages/products.php" class="btn">Découvrir la collection</a>
    </div>
</section>

<section class="products-section">
    <div class="section-heading">
        <span>NOTRE SÉLECTION</span>
        <h2>Produits populaires</h2>
    </div>

    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img
                    src="assets/images/<?= htmlspecialchars($product['image']) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>"
                >

                <div class="product-info">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="price">
                        <?= number_format($product['price'], 2) ?> DH
                    </p>
                    <a class="btn" href="pages/product-details.php?id=<?= $product['id'] ?>">
                        Voir le produit
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include "includes/footer.php"; ?>
