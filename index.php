<?php
// Grupo Croácia — Roteador principal
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$rawPage = $_GET['page'] ?? 'home';
$page = preg_replace('/[^a-z0-9\-]/', '', strtolower((string)$rawPage));
if ($page === '') $page = 'home';

$validPages = [
    'home'                 => 'home.php',
    'equipamentos'         => 'equipamentos.php',
    'equipamento'          => 'equipamento-detalhe.php',
    'guindastes'           => 'guindastes.php',
    'guindaste'            => 'guindaste-detalhe.php',
    'servicos'             => 'servicos.php',
    'sobre'                => 'sobre.php',
    'blog'                 => 'blog.php',
    'post'                 => 'blog-post.php',
    'contato'              => 'contato.php',
    'trabalhe-conosco'     => 'trabalhe-conosco.php',
    'sitemap'              => 'sitemap.php',
];

if (!isset($validPages[$page])) {
    http_response_code(404);
    require __DIR__ . '/pages/404.php';
    exit;
}

require __DIR__ . '/pages/' . $validPages[$page];
