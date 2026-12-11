
<?php
session_start();
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    http_response_code(404);
    exit("Produit introuvable.");
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    exit("Produit introuvable.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if (!$quantity || $quantity < 1) {
        $message = "Quantité invalide.";
    } elseif ($quantity > $product['stock']) {
        $message = "Stock insuffisant.";
    } else {
        $_SESSION['cart'] ??= [];
        $current = $_SESSION['cart'][$id] ?? 0;

        if ($current + $quantity > $product['stock']) {
            $message = "La quantité demandée dépasse le stock disponible.";
        } else {
            $_SESSION['cart'][$id] = $current + $quantity;
            $message = "Produit ajouté au panier !";
        }
    }
}

include "../includes/header.php";
?>

<section class="detail-container">
    <img src="../assets/images/<?= htmlspecialchars($product['image']) ?>"
         alt="<?= htmlspecialchars($product['name']) ?>">

    <div class="detail-info">
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p><?= htmlspecialchars($product['description']) ?></p>
        <h2 class="price"><?= number_format($product['price'], 2) ?> DH</h2>
        <p>Stock disponible : <?= (int)$product['stock'] ?></p>

        <?php if ($message): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Quantité :</label>
            <input type="number" name="quantity" value="1"
                   min="1" max="<?= (int)$product['stock'] ?>" required>

            <button type="submit" class="btn">Ajouter au panier</button>
        </form>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
