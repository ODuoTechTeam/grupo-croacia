<?php
// Grupo Croácia — Autenticação admin

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

function admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']);
}
function admin_require_login(): void {
    if (!admin_logged_in()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}
function admin_user(): ?array {
    return $_SESSION['admin_user'] ?? null;
}
function admin_login(string $email, string $senha): bool {
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([trim($email)]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($senha, $user['senha'])) {
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['admin_id']   = (int)$user['id'];
    $_SESSION['admin_user'] = [
        'id'    => (int)$user['id'],
        'nome'  => $user['nome'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];
    return true;
}
function admin_logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
