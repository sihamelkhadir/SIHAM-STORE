
<?php
session_start();
require_once "../config/database.php";

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']);
    }

    session_destroy();
    header("Location: ../index.php");
    exit;
}

$error = "";
$success = isset($_GET['registered']) ? "Votre compte a été créé. Connectez-vous." : "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        header("Location: ../index.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}

include "../includes/header.php";
?>

<section class="auth-container">
    <h1>Connexion</h1>

    <?php if ($success): ?>
        <p class="message"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
</section>

<?php include "../includes/footer.php"; ?>
