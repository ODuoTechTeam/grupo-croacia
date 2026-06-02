<?php
// pages/equipamento-detalhe.php — ?slug=
$slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['slug'] ?? ''));
if (!$slug) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT e.*, c.nome AS categoria_nome, c.slug AS categoria_slug, c.tipo AS categoria_linha
      FROM equipamentos e
      LEFT JOIN categorias_equipamentos c ON c.id = e.categoria_id
     WHERE e.slug = :slug AND e.ativo = 1
     LIMIT 1
");
$stmt->execute([':slug' => $slug]);
$eq = $stmt->fetch();
if (!$eq) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle       = $eq['nome'] . ' — ' . SITE_NAME;
$pageDescription = mb_strimwidth(strip_tags($eq['descricao'] ?? SITE_DESCRIPTION), 0, 160, '…');
$activeNav       = 'equipamentos';

// Relacionados
$rel = $pdo->prepare("
    SELECT e.*, c.nome AS categoria_nome, c.slug AS categoria_slug
      FROM equipamentos e
      LEFT JOIN categorias_equipamentos c ON c.id = e.categoria_id
     WHERE e.ativo = 1 AND e.categoria_id = :cat AND e.id <> :id
     ORDER BY e.destaque DESC, e.created_at DESC
     LIMIT 4
");
$rel->execute([':cat' => $eq['categoria_id'], ':id' => $eq['id']]);
$relacionados = $rel->fetchAll();

$tipoLabel = ['locacao' => 'Locação', 'venda' => 'Venda', 'ambos' => 'Locação e Venda'][$eq['tipo']] ?? 'Locação';
$tipoClass = ['locacao' => 'type-locacao', 'venda' => 'type-venda', 'ambos' => 'type-ambos'][$eq['tipo']] ?? '';
$linhaLabel = $eq['categoria_linha'] === 'linha_leve' ? 'Linha Leve' : 'Linha Profissional';

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Equipamentos', 'url' => url('equipamentos')],
    ['label' => $eq['categoria_nome'], 'url' => url('equipamentos?cat=' . urlencode($eq['categoria_slug']))],
    ['label' => $eq['nome']],
];

$imgMain = !empty($eq['imagem']) ? upload_url('equipamentos/' . $eq['imagem']) : '';

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero inner-hero--mini">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
  </div>
</section>

<section style="background:white;">
  <div class="container">
    <div class="eq-detail">
      <div class="eq-image">
        <?php if ($imgMain): ?>
          <img src="<?= e($imgMain) ?>" alt="<?= e($eq['nome']) ?>">
        <?php else: ?>
          <div class="placeholder-mark">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12l8.73-5.04M12 22V12"/></svg>
          </div>
          <span class="placeholder-tag">// foto · <?= e(mb_strtolower($eq['nome'])) ?></span>
        <?php endif; ?>
      </div>
      <div class="eq-info">
        <div class="badges">
          <span class="equip-cat"><?= e($eq['categoria_nome']) ?></span>
          <span class="equip-cat <?= e($tipoClass) ?>"><?= e($tipoLabel) ?></span>
          <span class="equip-cat" style="background:#10b981;">● Disponível</span>
        </div>
        <h1><?= e($eq['nome']) ?></h1>
        <?php if (!empty($eq['descricao'])): ?>
          <p class="desc"><?= e($eq['descricao']) ?></p>
        <?php endif; ?>
        <div class="eq-specs">
          <h3>Especificações Técnicas</h3>
          <table>
            <tbody>
              <tr><td>Categoria</td><td><?= e($eq['categoria_nome']) ?></td></tr>
              <tr><td>Linha</td><td><?= e($linhaLabel) ?></td></tr>
              <tr><td>Tipo de serviço</td><td><?= e($tipoLabel) ?></td></tr>
              <?php
                if (!empty($eq['especificacoes'])) {
                    $linhas = array_filter(array_map('trim', explode("\n", $eq['especificacoes'])));
                    foreach ($linhas as $linha) {
                        $parts = explode(':', $linha, 2);
                        $k = trim($parts[0] ?? '');
                        $v = trim($parts[1] ?? '');
                        if ($k === '' && $v === '') continue;
                        if ($v === '') { $v = $k; $k = 'Detalhe'; }
                        echo '<tr><td>' . e($k) . '</td><td>' . e($v) . '</td></tr>';
                    }
                }
              ?>
              <tr><td>Origem</td><td>Nacional</td></tr>
              <tr><td>Garantia</td><td>12 meses (venda) · contrato (locação)</td></tr>
            </tbody>
          </table>
        </div>
        <div class="eq-actions">
          <a href="<?= e(whatsapp_link('eq')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp" style="justify-content:center; padding:18px 24px; font-size:16px; text-transform:uppercase; letter-spacing:1px;">
            <svg width="20" height="20" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.717.315-.43.444-1.092 1.26-1.092 2.522 0 1.246.546 2.45 1.302 3.387 1.32 1.74 3.09 3.05 5.205 3.722.413.13 2.337.83 3.046.83.73 0 1.474-.287 1.92-.86.272-.345.44-.722.44-1.16 0-.157-.044-.302-.115-.43-.157-.302-2.408-1.336-2.794-1.522-.157-.058-.302-.072-.43-.072z"/><path d="M16.05 0C7.18 0 0 7.18 0 16.05c0 2.95.804 5.84 2.327 8.358L.05 32l7.91-2.077a16.044 16.044 0 0 0 8.09 2.18c8.87 0 16.05-7.18 16.05-16.05S24.92 0 16.05 0zm0 28.872c-2.4 0-4.752-.65-6.795-1.873l-.488-.288-5.04 1.32 1.345-4.91-.32-.51A13.234 13.234 0 0 1 2.834 16.05c0-7.298 5.94-13.237 13.238-13.237s13.237 5.94 13.237 13.237c0 7.298-5.939 13.237-13.237 13.237z"/></svg>
            Solicitar Orçamento pelo WhatsApp
          </a>
          <a href="tel:+<?= e(EMPRESA_TELEFONE_RAW) ?>" class="btn btn-outline-red" style="justify-content:center; padding:16px 24px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/></svg>
            Ligar — <?= e(EMPRESA_TELEFONE) ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($relacionados): ?>
<section class="section section--gray">
  <div class="container">
    <div class="section-head" style="text-align:left; margin-bottom:32px;">
      <div class="eyebrow">Equipamentos</div>
      <h2 class="section-title">Você também pode gostar</h2>
    </div>
    <div class="equip-grid">
      <?php foreach ($relacionados as $equip) include __DIR__ . '/../includes/card-equipamento.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
include __DIR__ . '/../includes/cta-section.php';
include __DIR__ . '/../includes/footer.php';
