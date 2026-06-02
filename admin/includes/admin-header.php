<?php
require_once __DIR__ . '/../../config/auth.php';
admin_require_login();
$adminUser  = admin_user();
$adminTitle = $adminTitle ?? 'Painel';
$activeMenu = $activeMenu ?? '';
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($adminTitle) ?> — Admin <?= e(SITE_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=<?= filemtime(__DIR__ . '/../../assets/css/admin.css') ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
  <?php include __DIR__ . '/admin-sidebar.php'; ?>
  <div class="admin-main">
    <div class="admin-topbar">
      <button class="admin-side-toggle" id="admin-side-toggle" aria-label="Abrir menu">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      </button>
      <h1><?= e($adminTitle) ?></h1>
      <div class="admin-user">
        <div class="avatar"><?= e(mb_strtoupper(mb_substr($adminUser['nome'] ?? 'A', 0, 1))) ?></div>
        <div class="admin-user-info">
          <div class="name"><?= e($adminUser['nome'] ?? 'Admin') ?></div>
          <div class="role"><?= e(ucfirst($adminUser['role'] ?? 'admin')) ?></div>
        </div>
        <a href="<?= url('admin/logout.php') ?>" class="admin-logout-btn" title="Sair">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        </a>
      </div>
    </div>
    <div class="admin-content">
