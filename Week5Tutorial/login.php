<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
requireCsrf();
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title><link rel="stylesheet" href="style.css"></head>
<body><section>
    <h1>Login</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <?= csrfField() ?>
        <p><label>Username <input name="username" required autocomplete="username" value="<?= htmlspecialchars($username) ?>"></label></p>
        <p><label>Password <input type="password" name="password" required autocomplete="current-password"></label></p>
        <button type="submit">Login</button>
    </form>
    <p><a href="register.php">Register</a> | <a href="index.php">Home</a></p>
</section></body></html>
