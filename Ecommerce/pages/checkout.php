
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (!$cart) {
    header("Location: cart.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();

        $total = 0;
        $items = [];

        foreach ($cart as $productId => $quantity) {
            $stmt = $pdo->prepare(
                "SELECT * FROM products WHERE id = ? FOR UPDATE"
            );
            $stmt->execute([(int)$productId]);
            $product = $stmt->fetch();

            if (!$product || $quantity < 1 || $quantity > $product['stock']) {
                throw new Exception("Stock insuffisant pour un produit.");
            }

            $items[] = [
                'id' => $product['id'],
                'quantity' => $quantity,
                'price' => $product['price']
            ];

            $total += $product['price'] * $quantity;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO orders (user_id, total) VALUES (?, ?)"
        );
        $stmt->execute([$_SESSION['user_id'], $total]);

        $orderId = $pdo->lastInsertId();

        foreach ($items as $item) {
            $stmt = $pdo->prepare(
                "INSERT INTO order_items (order_id, product_id, quantity, price)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $orderId,
                $item['id'],
                $item['quantity'],
                $item['price']
            ]);

            $stmt = $pdo->prepare(
                "UPDATE products SET stock = stock - ? WHERE id = ?"
            );
            $stmt->execute([$item['quantity'], $item['id']]);
        }

        $pdo->commit();

        unset($_SESSION['cart']);

        header("Location: ../index.php?order=success");
        exit;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $e->getMessage();
    }
}

include "../includes/header.php";
?>

<section class="auth-container">
    <h1>Confirmation de commande</h1>

    <p>Vous êtes connecté en tant que :
        <?= htmlspecialchars($_SESSION['user_name']) ?>
    </p>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Vous allez confirmer votre commande.</p>

    <form method="POST">
        <button type="submit" class="btn">Confirmer ma commande</button>
    </form>

    <p><a href="cart.php">Retour au panier</a></p>
</section>

<?php include "../includes/footer.php"; ?>
