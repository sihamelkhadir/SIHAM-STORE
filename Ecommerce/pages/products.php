
<?php
session_start();
require_once "../config/database.php";

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();

include "../includes/header.php";
?>

<section class="products-section">
    <div class="section-heading">
        <span>EXPLOREZ NOTRE BOUTIQUE</span>
        <h2>Tous nos produits</h2>
    </div>

    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>">

                <div class="product-info">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="price"><?= number_format($product['price'], 2) ?> DH</p>
                    <p>Stock : <?= (int)$product['stock'] ?></p>
                    <a class="btn"
                       href="product-details.php?id=<?= (int)$product['id'] ?>">
                        Voir détails
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
