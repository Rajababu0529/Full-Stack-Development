<?php
require_once __DIR__ . '/session_config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
requireCsrf();
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600, 'path' => $params['path'],
    'domain' => $params['domain'], 'secure' => $params['secure'],
    'httponly' => $params['httponly'], 'samesite' => 'Lax'
]);
session_destroy();
header('Location: login.php');
exit;
