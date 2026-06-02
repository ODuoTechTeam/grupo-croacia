<?php
// Grupo Croácia — Conexão PDO MySQL (TEMPLATE)
//
// Copie este arquivo para config/database.php e ajuste as credenciais.
// config/database.php está no .gitignore e NÃO deve ser commitado.
//
// Em produção, prefira definir as credenciais via variáveis de ambiente
// (DB_HOST, DB_NAME, DB_USER, DB_PASS) — elas sobrescrevem os defaults abaixo.

// ============================================================
// PRODUÇÃO (Hostinger / outro host)
// ============================================================
$dbHost = 'localhost';
$dbName = 'nome_do_banco_aqui';
$dbUser = 'usuario_do_banco';
$dbPass = 'SENHA_AQUI';

// ============================================================
// Local (XAMPP) — detectado automaticamente quando HTTP_HOST é localhost
// ============================================================
if (($_SERVER['HTTP_HOST'] ?? '') === 'localhost' || str_starts_with($_SERVER['HTTP_HOST'] ?? '', 'localhost:')) {
    $dbHost = 'localhost';
    $dbName = 'grupo_croacia';
    $dbUser = 'root';
    $dbPass = '';
}

// Override por variáveis de ambiente (recomendado para produção)
$dbHost = getenv('DB_HOST') ?: $dbHost;
$dbName = getenv('DB_NAME') ?: $dbName;
$dbUser = getenv('DB_USER') ?: $dbUser;
$dbPass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : $dbPass;

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    if (ini_get('display_errors')) {
        die('Erro de conexão com o banco: ' . htmlspecialchars($e->getMessage()));
    }
    die('Erro interno. Tente novamente em instantes.');
}
