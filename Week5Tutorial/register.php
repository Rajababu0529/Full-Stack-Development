<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
requireCsrf();
$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!preg_match('/\A[a-zA-Z0-9_]{3,50}\z/', $username)) {
        $error = 'Use 3–50 letters, numbers or underscores for your username.';
    } elseif (strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Use a password between 8 and 72 bytes.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = 'That username is already taken.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
                $stmt->execute([$username, $hash]);
                header('Location: login.php');
                exit;
            }
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'That username is already taken.';
            } else {
                error_log($e->getMessage());
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register</title><link rel="stylesheet" href="style.css"></head>
<body><section>
    <h1>Register</h1>
    <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
        <?= csrfField() ?>
        <p><label>Username <input name="username" required maxlength="50" autocomplete="username" value="<?= htmlspecialchars($username) ?>"></label></p>
        <p><label>Password <input type="password" name="password" required autocomplete="new-password"></label></p>
        <button type="submit">Register</button>
    </form>
    <p><a href="login.php">Login</a> | <a href="index.php">Home</a></p>
</section></body></html>
