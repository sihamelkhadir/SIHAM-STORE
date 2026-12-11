
<?php
session_start();
require_once "../config/database.php";

$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;

if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $removeId = filter_input(INPUT_POST, 'remove', FILTER_VALIDATE_INT);
    if ($removeId && isset($_SESSION['cart'][$removeId])) {
        unset($_SESSION['cart'][$removeId]);
    }
    header("Location: cart.php");
    exit;
}

include "../includes/header.php";
?>

<section class="products-section">
    <div class="section-heading">
        <span>VOTRE SÉLECTION</span>
        <h2>Mon panier</h2>
    </div>

    <?php if (!$products): ?>
        <p>Votre panier est vide.</p>
        <a href="products.php" class="btn">Découvrir les produits</a>
    <?php else: ?>

        <div class="cart-list">
            <?php foreach ($products as $product):
                $quantity = (int)$cart[$product['id']];
                $subtotal = $quantity * (float)$product['price'];
                $total += $subtotal;
            ?>
                <div class="cart-item">
                    <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>"
                         alt="<?= htmlspecialchars($product['name']) ?>">

                    <div>
                        <h3><?= htmlspecialchars($product['name']) ?></h3>
                        <p>Prix : <?= number_format($product['price'], 2) ?> DH</p>
                        <p>Quantité : <?= $quantity ?></p>
                        <p>Sous-total : <?= number_format($subtotal, 2) ?> DH</p>
                        <form method="POST">
                            <button class="remove-btn" name="remove"
                                    value="<?= (int)$product['id'] ?>">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h2 class="cart-total">Total : <?= number_format($total, 2) ?> DH</h2>
        <a href="checkout.php" class="btn">Passer la commande</a>
    <?php endif; ?>
</section>

<?php include "../includes/footer.php"; ?>
