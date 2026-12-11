
<?php

echo "<h2>Test de connexion MySQL</h2>";

try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3307;dbname=ecommerce_db;charset=utf8mb4",
        "root",
        ""
    );

    echo "<h2 style='color:green'>Connexion réussie !</h2>";

} catch (PDOException $e) {
    echo "<h2 style='color:red'>Erreur exacte :</h2>";
    echo $e->getMessage();
}
