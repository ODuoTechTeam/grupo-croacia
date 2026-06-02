<?php
require_once __DIR__ . '/../config/auth.php';

// Se já logado, redireciona
if (admin_logged_in()) {
    header('Location: ' . BASE_URL . '/admin/');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['_csrf'] ?? '')) {
        $error = 'Sessão expirada. Atualize a página.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $senha = (string)($_POST['senha'] ?? '');
        if (admin_login($email, $senha)) {
            header('Location: ' . BASE_URL . '/admin/');
            exit;
        }
        $error = 'Email ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin — <?= e(SITE_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=<?= filemtime(__DIR__ . '/../assets/css/admin.css') ?>">
<style>
  body { background: var(--blue-deep); min-height: 100vh; display: grid; place-items: center; padding: 24px; }
  .login-card { background: white; border-radius: 12px; padding: 48px; width: 100%; max-width: 440px; box-shadow: 0 30px 80px rgba(0,0,0,.4); position: relative; overflow: hidden; }
  .login-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; background: var(--red); }
  .login-card .logo { display: flex; flex-direction: column; align-items: center; gap: 8px; color: var(--blue-dark); justify-content: center; }
  .login-card .logo small { font-family: var(--font-heading); font-weight: 700; font-size: 11px; letter-spacing: 4px; color: var(--gray-mid); text-transform: uppercase; }
  .login-card h1 { font-family: var(--font-heading); font-size: 22px; color: var(--black-soft); margin: 24px 0 6px; text-align: center; }
  .login-card .sub { color: var(--gray-mid); font-size: 14px; margin-bottom: 28px; text-align: center; }
</style>
</head>
<body>
<div class="login-card">
  <a href="<?= url('') ?>" class="logo" aria-label="Grupo Croácia">
    <img src="<?= asset('img/logo-croacia.png') ?>" alt="Grupo Croácia" class="logo-img">
    <small>Admin Panel</small>
  </a>
  <h1>Entrar no painel</h1>
  <p class="sub">Acesso restrito à equipe Grupo Croácia.</p>

  <?php if ($error): ?>
    <div class="alert alert-error" style="margin-bottom:20px;"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" action="<?= url('admin/login.php') ?>">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <div class="form-field">
      <label>Email</label>
      <input type="email" name="email" autofocus required value="<?= e($_POST['email'] ?? '') ?>" placeholder="seu@email.com">
    </div>
    <div class="form-field">
      <label>Senha</label>
      <input type="password" name="senha" required placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-primary btn-block" style="padding:14px; margin-top:12px;">Entrar</button>
  </form>
  <p style="text-align:center; margin-top:24px; font-size:12px; color: var(--gray-mid);">
    <a href="<?= url('') ?>" style="color: var(--gray-mid);">← Voltar ao site</a>
  </p>
</div>
</body>
</html>
