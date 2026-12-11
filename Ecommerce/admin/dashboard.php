
<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    exit("Accès refusé.");
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $image = trim($_POST['image'] ?? 'default.jpg');

    if ($name !== '' && $price !== false && $price > 0
        && $stock !== false && $stock >= 0
        && $image !== '') {

        $stmt = $pdo->prepare(
            "INSERT INTO products (name, description, price, image, stock)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->execute([$name, $description, $price, $image, $stock]);
        $message = "Produit ajouté avec succès.";
    } else {
        $message = "Veuillez vérifier les informations.";
    }
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$orders = $pdo->query(
    "SELECT orders.*, users.name
     FROM orders JOIN users ON orders.user_id = users.id
     ORDER BY orders.id DESC"
)->fetchAll();

include "../includes/header.php";
?>

<section class="products-section">
    <div class="section-heading">
        <span>ADMINISTRATION</span>
        <h2>Tableau de bord</h2>
    </div>

    <div class="admin-form">
        <h2>Ajouter un produit</h2>

        <?php if ($message): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Nom du produit</label>
            <input type="text" name="name" required>

            <label>Description</label>
            <textarea name="description"></textarea>

            <label>Prix en DH</label>
            <input type="number" name="price" min="0.01"
                   step="0.01" required>

            <label>Nom de l'image (exemple : sac.jpg)</label>
            <input type="text" name="image" required>

            <label>Stock</label>
            <input type="number" name="stock" min="0" required>

            <button class="btn" type="submit">Ajouter le produit</button>
        </form>
    </div>

    <h2>Liste des produits</h2>

    <div class="admin-list">
        <?php foreach ($products as $product): ?>
            <p>
                <?= htmlspecialchars($product['name']) ?>
                — <?= number_format($product['price'], 2) ?> DH
                — Stock : <?= (int)$product['stock'] ?>
            </p>
        <?php endforeach; ?>
    </div>

    <h2>Commandes reçues</h2>

    <div class="admin-list">
        <?php foreach ($orders as $order): ?>
            <p>
                Commande #<?= (int)$order['id'] ?>
                — Client : <?= htmlspecialchars($order['name']) ?>
                — <?= number_format($order['total'], 2) ?> DH
                — <?= htmlspecialchars($order['status']) ?>
            </p>
        <?php endforeach; ?>
    </div>
</section>

<?php include "../includes/footer.php"; ?>
