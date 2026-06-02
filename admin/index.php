<?php
// admin/index.php — Roteador do painel admin
require_once __DIR__ . '/../config/auth.php';
admin_require_login();

$rawSection = $_GET['section'] ?? 'dashboard';
$section    = preg_replace('/[^a-z0-9\-]/', '', strtolower((string)$rawSection));
$action     = preg_replace('/[^a-z0-9\-]/', '', strtolower((string)($_GET['action'] ?? 'list')));

$validSections = [
    'dashboard'         => 'dashboard.php',
    'equipamentos'      => 'equipamentos/list.php',
    'equipamento-form'  => 'equipamentos/form.php',
    'guindastes'        => 'guindastes/list.php',
    'guindaste-form'    => 'guindastes/form.php',
    'blog'              => 'blog/list.php',
    'blog-form'         => 'blog/form.php',
    'categorias'        => 'categorias/gerenciar.php',
    'usuarios'          => 'usuarios/list.php',
    'usuario-form'      => 'usuarios/form.php',
    'configuracoes'     => 'configuracoes.php',
];

$file = $validSections[$section] ?? 'dashboard.php';
require __DIR__ . '/pages/' . $file;
