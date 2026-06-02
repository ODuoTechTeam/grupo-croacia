<?php
// pages/contato.php
$pageTitle       = 'Contato — ' . SITE_NAME;
$pageDescription = 'Visite nossas unidades em Cuiabá-MT, fale por telefone, WhatsApp ou e-mail.';
$activeNav       = 'contato';

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Contato'],
];

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
    <h1>Fale com o Grupo Croácia</h1>
    <p>Solicite um orçamento, tire dúvidas técnicas ou agende uma visita às nossas unidades.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="unidades">
      <div class="unit-card" style="margin-bottom:0;">
        <h3>Croácia Equipamentos</h3>
        <p>📍 <a href="<?= e(UNIDADE_EQ_MAP_LINK) ?>" target="_blank" rel="noopener" style="color:inherit;"><?= e(UNIDADE_EQ_END) ?></a></p>
        <p>📞 <a href="tel:+<?= e(EMPRESA_TELEFONE_RAW) ?>" style="color:inherit;"><?= e(UNIDADE_EQ_TEL) ?></a></p>
        <p>✉ <a href="mailto:<?= e(UNIDADE_EQ_EMAIL) ?>" style="color:inherit;"><?= e(UNIDADE_EQ_EMAIL) ?></a></p>
        <p>🕐 <?= e(UNIDADE_EQ_HORARIO) ?></p>
        <div class="map has-iframe" style="height:260px;">
          <iframe src="<?= e(UNIDADE_EQ_MAP_EMBED) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Mapa Croácia Equipamentos"></iframe>
        </div>
        <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
          <a href="<?= e(whatsapp_link('eq')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm">
            <svg width="14" height="14" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.717.315-.43.444-1.092 1.26-1.092 2.522 0 1.246.546 2.45 1.302 3.387 1.32 1.74 3.09 3.05 5.205 3.722.413.13 2.337.83 3.046.83.73 0 1.474-.287 1.92-.86.272-.345.44-.722.44-1.16 0-.157-.044-.302-.115-.43-.157-.302-2.408-1.336-2.794-1.522-.157-.058-.302-.072-.43-.072z"/><path d="M16.05 0C7.18 0 0 7.18 0 16.05c0 2.95.804 5.84 2.327 8.358L.05 32l7.91-2.077a16.044 16.044 0 0 0 8.09 2.18c8.87 0 16.05-7.18 16.05-16.05S24.92 0 16.05 0zm0 28.872c-2.4 0-4.752-.65-6.795-1.873l-.488-.288-5.04 1.32 1.345-4.91-.32-.51A13.234 13.234 0 0 1 2.834 16.05c0-7.298 5.94-13.237 13.238-13.237s13.237 5.94 13.237 13.237c0 7.298-5.939 13.237-13.237 13.237z"/></svg>
            WhatsApp
          </a>
          <a href="tel:+<?= e(EMPRESA_TELEFONE_RAW) ?>" class="btn btn-outline-red btn-sm">Ligar</a>
          <a href="<?= e(UNIDADE_EQ_MAP_LINK) ?>" target="_blank" rel="noopener" class="btn btn-outline-red btn-sm">Como chegar</a>
        </div>
      </div>
      <div class="unit-card" style="margin-bottom:0;">
        <h3>Croácia Guindastes</h3>
        <p>📍 <a href="<?= e(UNIDADE_GD_MAP_LINK) ?>" target="_blank" rel="noopener" style="color:inherit;"><?= e(UNIDADE_GD_END) ?></a></p>
        <p>📞 <a href="tel:+<?= e(EMPRESA_TELEFONE_RAW) ?>" style="color:inherit;"><?= e(UNIDADE_GD_TEL) ?></a></p>
        <p>✉ <a href="mailto:<?= e(UNIDADE_GD_EMAIL) ?>" style="color:inherit;"><?= e(UNIDADE_GD_EMAIL) ?></a></p>
        <p>🕐 <?= e(UNIDADE_GD_HORARIO) ?></p>
        <div class="map has-iframe" style="height:260px;">
          <iframe src="<?= e(UNIDADE_GD_MAP_EMBED) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen title="Mapa Croácia Guindastes"></iframe>
        </div>
        <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
          <a href="<?= e(whatsapp_link('gd')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm">
            <svg width="14" height="14" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.717.315-.43.444-1.092 1.26-1.092 2.522 0 1.246.546 2.45 1.302 3.387 1.32 1.74 3.09 3.05 5.205 3.722.413.13 2.337.83 3.046.83.73 0 1.474-.287 1.92-.86.272-.345.44-.722.44-1.16 0-.157-.044-.302-.115-.43-.157-.302-2.408-1.336-2.794-1.522-.157-.058-.302-.072-.43-.072z"/><path d="M16.05 0C7.18 0 0 7.18 0 16.05c0 2.95.804 5.84 2.327 8.358L.05 32l7.91-2.077a16.044 16.044 0 0 0 8.09 2.18c8.87 0 16.05-7.18 16.05-16.05S24.92 0 16.05 0zm0 28.872c-2.4 0-4.752-.65-6.795-1.873l-.488-.288-5.04 1.32 1.345-4.91-.32-.51A13.234 13.234 0 0 1 2.834 16.05c0-7.298 5.94-13.237 13.238-13.237s13.237 5.94 13.237 13.237c0 7.298-5.939 13.237-13.237 13.237z"/></svg>
            WhatsApp
          </a>
          <a href="tel:+<?= e(EMPRESA_TELEFONE_RAW) ?>" class="btn btn-outline-red btn-sm">Ligar</a>
          <a href="<?= e(UNIDADE_GD_MAP_LINK) ?>" target="_blank" rel="noopener" class="btn btn-outline-red btn-sm">Como chegar</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
include __DIR__ . '/../includes/cta-section.php';
include __DIR__ . '/../includes/footer.php';
