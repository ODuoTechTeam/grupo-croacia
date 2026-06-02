<?php
// pages/404.php
http_response_code(404);
$pageTitle       = 'Página não encontrada — ' . SITE_NAME;
$pageDescription = 'A página que você procura não existe ou foi movida.';
$activeNav       = '';
include __DIR__ . '/../includes/header.php';
?>
<section class="not-found">
  <div class="container">
    <h1>404</h1>
    <h2>Página não encontrada</h2>
    <p>A página que você procura não existe ou foi movida. Use os atalhos abaixo para voltar à navegação.</p>
    <div class="actions">
      <a href="<?= url('') ?>" class="btn btn-primary">Voltar à Home</a>
      <a href="<?= url('equipamentos') ?>" class="btn btn-outline-red">Ver Equipamentos</a>
      <a href="<?= url('contato') ?>" class="btn btn-outline-red">Falar Conosco</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
