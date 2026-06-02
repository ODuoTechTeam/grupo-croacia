<?php
// pages/guindaste-detalhe.php — ?slug=
$slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['slug'] ?? ''));
if (!$slug) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT g.*, c.nome AS categoria_nome, c.slug AS categoria_slug
      FROM guindastes g
      LEFT JOIN categorias_guindastes c ON c.id = g.categoria_id
     WHERE g.slug = :slug AND g.ativo = 1
     LIMIT 1
");
$stmt->execute([':slug' => $slug]);
$gd = $stmt->fetch();
if (!$gd) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle       = $gd['nome'] . ' — Palfinger · ' . SITE_NAME;
$pageDescription = mb_strimwidth(strip_tags($gd['descricao'] ?? SITE_DESCRIPTION), 0, 160, '…');
$activeNav       = 'guindastes';

$rel = $pdo->prepare("
    SELECT g.*, c.nome AS categoria_nome
      FROM guindastes g
      LEFT JOIN categorias_guindastes c ON c.id = g.categoria_id
     WHERE g.ativo = 1 AND g.linha = :linha AND g.id <> :id
     ORDER BY g.destaque DESC, g.created_at DESC
     LIMIT 4
");
$rel->execute([':linha' => $gd['linha'], ':id' => $gd['id']]);
$relacionados = $rel->fetchAll();

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Guindastes', 'url' => url('guindastes')],
    ['label' => $gd['categoria_nome']],
    ['label' => $gd['nome']],
];
$imgMain  = !empty($gd['imagem'])         ? upload_url('guindastes/' . $gd['imagem'])         : '';
$imgGraf  = !empty($gd['grafico_carga'])  ? upload_url('guindastes/' . $gd['grafico_carga'])  : '';

// Decodifica blocos
$caracteristicas = array_filter(array_map('trim', explode("\n", (string)($gd['caracteristicas'] ?? ''))));
$disponibilidade = array_filter(array_map('trim', explode("\n", (string)($gd['disponibilidade'] ?? ''))));
$dadosTecnicos   = array_filter(array_map('trim', explode("\n", (string)($gd['dados_tecnicos'] ?? ''))));
$tecs = !empty($gd['tecnologias']) ? json_decode($gd['tecnologias'], true) : [];
$tecOrder = ['hpsc' => 'Sistema HPSC', 'paltronic' => 'Paltronic 50', 'remoto' => 'Controle Remoto'];
$tecsAvail = [];
foreach ($tecOrder as $key => $tabLabel) {
    if (!empty($tecs[$key]['texto'])) {
        $tecsAvail[$key] = ['tab' => $tabLabel, 'titulo' => $tecs[$key]['titulo'] ?? $tabLabel, 'texto' => $tecs[$key]['texto']];
    }
}

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero inner-hero--mini">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
  </div>
</section>

<!-- Header do produto: imagem + stats + características -->
<section class="section gd-detail-top">
  <div class="container">
    <div class="gd-detail-grid">
      <div class="gd-detail-image">
        <?php if ($imgMain): ?>
          <img src="<?= e($imgMain) ?>" alt="<?= e($gd['nome']) ?>">
        <?php else: ?>
          <div class="gd-image-placeholder">
            <span class="palfinger-wordmark" style="font-size:14px; padding:6px 16px;">PALFINGER</span>
            <div style="margin-top:24px; font-family:ui-monospace,monospace; font-size:12px;">// foto · <?= e(strtolower($gd['nome'])) ?></div>
          </div>
        <?php endif; ?>
      </div>
      <div class="gd-detail-info">
        <span class="palfinger-wordmark" style="font-size:13px; padding:6px 14px;">PALFINGER</span>
        <h1 class="gd-name"><?= e($gd['nome']) ?></h1>
        <p class="gd-subtitle"><?= e($gd['subtitulo'] ?: 'Guindaste Articulado') ?></p>

        <?php if (!empty($gd['momento_carga']) || !empty($gd['alcance']) || !empty($gd['peso'])): ?>
          <div class="gd-stats">
            <?php if (!empty($gd['momento_carga'])): ?>
              <div class="gd-stat">
                <strong><?= e($gd['momento_carga']) ?></strong>
                <span>Momento máx<br>de carga</span>
              </div>
            <?php endif; ?>
            <?php if (!empty($gd['alcance'])): ?>
              <div class="gd-stat">
                <strong><?= e($gd['alcance']) ?></strong>
                <span>Alcance hidráulico<br>horizontal</span>
              </div>
            <?php endif; ?>
            <?php if (!empty($gd['peso'])): ?>
              <div class="gd-stat">
                <strong><?= e($gd['peso']) ?></strong>
                <span>Peso<br>do guindaste</span>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($gd['descricao'])): ?>
          <p class="gd-lead"><?= e($gd['descricao']) ?></p>
        <?php endif; ?>

        <?php if ($caracteristicas): ?>
          <ul class="gd-features">
            <?php foreach ($caracteristicas as $c): ?>
              <li><?= e(ltrim($c, '• ')) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php if ($disponibilidade): ?>
          <div class="gd-availability">
            <h4>Disponibilidade</h4>
            <ul>
              <?php foreach ($disponibilidade as $d): ?>
                <li><?= e(ltrim($d, '• ')) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <div class="gd-cta-row">
          <a href="<?= e(whatsapp_link('gd')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">
            <svg width="18" height="18" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.717.315-.43.444-1.092 1.26-1.092 2.522 0 1.246.546 2.45 1.302 3.387 1.32 1.74 3.09 3.05 5.205 3.722.413.13 2.337.83 3.046.83.73 0 1.474-.287 1.92-.86.272-.345.44-.722.44-1.16 0-.157-.044-.302-.115-.43-.157-.302-2.408-1.336-2.794-1.522-.157-.058-.302-.072-.43-.072z"/><path d="M16.05 0C7.18 0 0 7.18 0 16.05c0 2.95.804 5.84 2.327 8.358L.05 32l7.91-2.077a16.044 16.044 0 0 0 8.09 2.18c8.87 0 16.05-7.18 16.05-16.05S24.92 0 16.05 0zm0 28.872c-2.4 0-4.752-.65-6.795-1.873l-.488-.288-5.04 1.32 1.345-4.91-.32-.51A13.234 13.234 0 0 1 2.834 16.05c0-7.298 5.94-13.237 13.238-13.237s13.237 5.94 13.237 13.237c0 7.298-5.939 13.237-13.237 13.237z"/></svg>
            Solicitar Cotação
          </a>
          <a href="tel:+<?= e(EMPRESA_TELEFONE_RAW) ?>" class="btn btn-outline-red">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/></svg>
            <?= e(EMPRESA_TELEFONE) ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Tabs Tecnologias -->
<?php if ($tecsAvail): ?>
<section class="section section--gray">
  <div class="container">
    <div class="section-head" style="text-align:left;">
      <div class="eyebrow">Tecnologia Palfinger</div>
      <h2 class="section-title">Sistemas de Segurança e Operação</h2>
    </div>
    <div class="gd-tabs" data-tabs>
      <div class="gd-tabs-nav">
        <?php $i = 0; foreach ($tecsAvail as $key => $t): ?>
          <button type="button" class="gd-tab <?= $i === 0 ? 'active' : '' ?>" data-tab="tec-<?= e($key) ?>"><?= e($t['tab']) ?></button>
        <?php $i++; endforeach; ?>
      </div>
      <?php $i = 0; foreach ($tecsAvail as $key => $t): ?>
        <div class="gd-tab-panel <?= $i === 0 ? 'active' : '' ?>" id="tec-<?= e($key) ?>">
          <h3><?= e($t['titulo']) ?></h3>
          <?php foreach (array_filter(explode("\n\n", $t['texto'])) as $par): ?>
            <p><?= e($par) ?></p>
          <?php endforeach; ?>
        </div>
      <?php $i++; endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Tabs Dados técnicos / Gráfico de carga (sempre 2 abas) -->
<section class="section">
  <div class="container">
    <div class="section-head" style="text-align:left;">
      <div class="eyebrow">Especificações</div>
      <h2 class="section-title">Dados Técnicos</h2>
    </div>
    <div class="gd-tabs" data-tabs>
      <div class="gd-tabs-nav">
        <button type="button" class="gd-tab active" data-tab="dados-tec">Dados técnicos</button>
        <button type="button" class="gd-tab" data-tab="dados-graf">Gráficos de Carga</button>
      </div>
      <div class="gd-tab-panel active" id="dados-tec">
        <h3>Dados Técnicos</h3>
        <?php if ($dadosTecnicos): ?>
          <table class="gd-tech-table">
            <tbody>
              <?php foreach ($dadosTecnicos as $linha):
                $parts = explode(':', $linha, 2);
                $k = trim($parts[0] ?? '');
                $v = trim($parts[1] ?? '');
                if ($k === '' || $v === '') continue; ?>
                <tr><td><?= e($k) ?></td><td><?= e($v) ?></td></tr>
              <?php endforeach; ?>
              <?php if (!empty($gd['capacidade'])): ?>
                <tr><td>Modelo</td><td><?= e($gd['capacidade']) ?></td></tr>
              <?php endif; ?>
              <tr><td>Linha</td><td><?= e($gd['categoria_nome']) ?></td></tr>
              <tr><td>Garantia</td><td>3 anos Palfinger</td></tr>
              <tr><td>Suporte técnico</td><td>Autorizado MT/MS/RO/AC</td></tr>
            </tbody>
          </table>
        <?php else: ?>
          <table class="gd-tech-table">
            <tbody>
              <?php if (!empty($gd['momento_carga'])): ?><tr><td>Momento máximo de carga</td><td><?= e($gd['momento_carga']) ?></td></tr><?php endif; ?>
              <?php if (!empty($gd['alcance'])): ?><tr><td>Alcance hidráulico horizontal</td><td><?= e($gd['alcance']) ?></td></tr><?php endif; ?>
              <?php if (!empty($gd['peso'])): ?><tr><td>Peso (std)</td><td><?= e($gd['peso']) ?></td></tr><?php endif; ?>
              <?php if (!empty($gd['capacidade'])): ?><tr><td>Modelo</td><td><?= e($gd['capacidade']) ?></td></tr><?php endif; ?>
              <tr><td>Linha</td><td><?= e($gd['categoria_nome']) ?></td></tr>
              <tr><td>Garantia</td><td>3 anos Palfinger</td></tr>
              <tr><td>Suporte técnico</td><td>Autorizado MT/MS/RO/AC</td></tr>
            </tbody>
          </table>
          <p style="margin-top:18px; font-size:13px; color:var(--gray-mid); font-style:italic;">Mais especificações disponíveis sob consulta — fale com nossos especialistas.</p>
        <?php endif; ?>
      </div>
      <div class="gd-tab-panel" id="dados-graf">
        <h3>Gráficos de Carga</h3>
        <?php if ($imgGraf): ?>
          <div class="gd-grafico">
            <img src="<?= e($imgGraf) ?>" alt="Gráfico de carga - <?= e($gd['nome']) ?>">
          </div>
        <?php else: ?>
          <div class="gd-grafico-empty">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 17l4-8 4 4 6-10"/></svg>
            <p>Solicite o gráfico de carga deste modelo com nossa equipe técnica.</p>
            <a href="<?= e(whatsapp_link('gd')) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Solicitar pelo WhatsApp</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php if ($relacionados): ?>
<section class="section section--gray">
  <div class="container">
    <div class="section-head" style="text-align:left; margin-bottom:32px;">
      <div class="eyebrow">Linha <?= e(strtoupper($gd['linha'])) ?></div>
      <h2 class="section-title">Outros modelos</h2>
    </div>
    <div class="linha-grid">
      <?php foreach ($relacionados as $guindaste) include __DIR__ . '/../includes/card-guindaste.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
