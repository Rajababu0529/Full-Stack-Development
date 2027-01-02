<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') . '">';
}

function requireCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        (!is_string($_POST['csrf_token'] ?? null) ||
         !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']))) {
        http_response_code(403);
        exit('Form expired. Go back, reload the page and try again.');
    }
}
