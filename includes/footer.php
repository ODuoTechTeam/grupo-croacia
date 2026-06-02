<?php
// includes/footer.php
?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a href="<?= url('') ?>" class="logo" style="color: white;" aria-label="<?= e(SITE_NAME) ?>">
          <img src="<?= asset('img/logo-croacia.png') ?>" alt="<?= e(SITE_NAME) ?>" class="logo-img">
        </a>
        <p style="margin-top:18px; max-width:280px;">
          Mais de 30 anos no mercado mato-grossense, atendendo construtoras, prefeituras e operações especiais.
        </p>
        <div class="brand-line">
          Parceria oficial <span class="palfinger">PALFINGER</span>
        </div>
      </div>
      <div>
        <h4>Acesso Rápido</h4>
        <ul>
          <li><a href="<?= url('') ?>">Home</a></li>
          <li><a href="<?= url('equipamentos') ?>">Equipamentos</a></li>
          <li><a href="<?= url('guindastes') ?>">Guindastes</a></li>
          <li><a href="<?= url('servicos') ?>">Serviços</a></li>
          <li><a href="<?= url('blog') ?>">Blog</a></li>
          <li><a href="<?= url('sobre') ?>">Sobre</a></li>
          <li><a href="<?= url('contato') ?>">Contato</a></li>
          <li><a href="<?= url('trabalhe-conosco') ?>">Trabalhe Conosco</a></li>
        </ul>
      </div>
      <div>
        <h4><?= e(UNIDADE_EQ_NOME) ?></h4>
        <p><?= e(UNIDADE_EQ_END) ?></p>
        <p style="margin-top:10px;"><?= e(UNIDADE_EQ_TEL) ?><br><?= e(UNIDADE_EQ_EMAIL) ?></p>
        <p style="margin-top:10px;"><?= e(UNIDADE_EQ_HORARIO) ?></p>
      </div>
      <div>
        <h4><?= e(UNIDADE_GD_NOME) ?></h4>
        <p><?= e(UNIDADE_GD_END) ?></p>
        <p style="margin-top:10px;"><?= e(UNIDADE_GD_TEL) ?><br><?= e(UNIDADE_GD_EMAIL) ?></p>
        <p style="margin-top:10px;"><?= e(UNIDADE_GD_HORARIO) ?></p>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; <?= date('Y') ?> Grupo Croácia. Todos os direitos reservados. ·
      <a href="<?= url('admin') ?>" style="color: rgba(255,255,255,.4);">Admin</a>
    </div>
  </div>
</footer>

<?php include __DIR__ . '/whatsapp-float.php'; ?>

<script src="<?= asset('js/script.js') ?>?v=<?= filemtime(__DIR__ . '/../assets/js/script.js') ?>" defer></script>
</body>
</html>
