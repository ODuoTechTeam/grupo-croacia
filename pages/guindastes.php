<?php
// pages/guindastes.php
$pageTitle       = 'Guindastes Palfinger — ' . SITE_NAME;
$pageDescription = 'Soluções premium Palfinger para movimentação de cargas. Vendas, locação, peças, integração de carrocerias e suporte técnico autorizado em MT, MS, RO e AC.';
$activeNav       = 'guindastes';

$linhaPK = $pdo->query("
    SELECT g.*, c.nome AS categoria_nome
      FROM guindastes g
      LEFT JOIN categorias_guindastes c ON c.id = g.categoria_id
     WHERE g.ativo = 1 AND g.linha = 'pk'
     ORDER BY g.destaque DESC, g.created_at DESC
")->fetchAll();
$linhaMD = $pdo->query("
    SELECT g.*, c.nome AS categoria_nome
      FROM guindastes g
      LEFT JOIN categorias_guindastes c ON c.id = g.categoria_id
     WHERE g.ativo = 1 AND g.linha = 'md'
     ORDER BY g.destaque DESC, g.created_at DESC
")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<section class="guindaste-hero">
  <div class="container">
    <span class="palfinger-badge">★ Representante Exclusivo MT · MS · RO · AC</span>
    <h1>Guindastes Articulados <span style="color: var(--yellow);">Palfinger</span></h1>
    <p>Soluções premium para movimentação de cargas. Vendas, locação, peças, integração de carrocerias e suporte técnico autorizado.</p>
    <div style="margin-top:32px; display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
      <a class="btn btn-primary" href="#linhas">
        Ver Linhas de Produto
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
      <a class="btn btn-outline-light" href="<?= url('contato') ?>">Falar com Especialista</a>
    </div>
  </div>
</section>

<section class="section" id="linhas">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Catálogo</div>
      <h2 class="section-title">Linhas de Produto</h2>
      <div class="title-rule"></div>
    </div>
    <div class="linha-grid">
      <div class="linha-card">
        <div class="linha-cover">
          <img src="<?= asset('img/linha-pk.avif') ?>" alt="Linha PK Palfinger" loading="lazy">
          <span class="garantia">★ 3 ANOS DE GARANTIA</span>
        </div>
        <div class="linha-body">
          <h3>Linha PK <span class="palfinger-wordmark">PALFINGER</span></h3>
          <p>Guindastes articulados de médio e grande porte para aplicações pesadas — construção, óleo &amp; gás, energia.</p>
          <ul>
            <li>Capacidades de 8 a 200 t·m</li>
            <li>Sistema HPSC de estabilidade</li>
            <li>Geometria inteligente Power Link Plus</li>
            <li>Comando rádio remoto</li>
          </ul>
          <a href="#produtos-pk" class="btn btn-primary" style="margin-top:24px;">Ver produtos
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      </div>
      <div class="linha-card">
        <div class="linha-cover">
          <img src="<?= asset('img/linha-md.avif') ?>" alt="Linha MD Palfinger" loading="lazy">
          <span class="garantia">★ 3 ANOS DE GARANTIA</span>
        </div>
        <div class="linha-body">
          <h3>Linha MD <span class="palfinger-wordmark">PALFINGER</span></h3>
          <p>Guindastes compactos para distribuição urbana e logística — leves, rápidos, eficientes.</p>
          <ul>
            <li>Capacidades até 15 t·m</li>
            <li>Operação ágil em espaços restritos</li>
            <li>Baixo peso próprio</li>
            <li>Eficiência de combustível</li>
          </ul>
          <a href="#produtos-md" class="btn btn-primary" style="margin-top:24px;">Ver produtos
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($linhaPK): ?>
<section class="section section--gray" id="produtos-pk">
  <div class="container">
    <div class="section-head" style="text-align:left;">
      <div class="eyebrow">Linha PK</div>
      <h2 class="section-title">Modelos Linha PK</h2>
    </div>
    <div class="linha-grid">
      <?php foreach ($linhaPK as $guindaste) include __DIR__ . '/../includes/card-guindaste.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($linhaMD): ?>
<section class="section" id="produtos-md">
  <div class="container">
    <div class="section-head" style="text-align:left;">
      <div class="eyebrow">Linha MD</div>
      <h2 class="section-title">Modelos Linha MD</h2>
    </div>
    <div class="linha-grid">
      <?php foreach ($linhaMD as $guindaste) include __DIR__ . '/../includes/card-guindaste.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section--gray">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Tecnologia Palfinger</div>
      <h2 class="section-title">Destaques da Marca</h2>
    </div>
    <div class="serv-grid">
      <?php foreach ([
        ['title' => 'Proteção contra Sobrecarga', 'desc' => 'Sistema HPSC monitora estabilidade em tempo real.'],
        ['title' => 'Sistema Regenerativo',       'desc' => 'Recuperação de energia hidráulica reduz consumo.'],
        ['title' => 'Geometria Inteligente',      'desc' => 'Power Link Plus para alcance e potência otimizados.'],
      ] as $b): ?>
      <div class="serv-card" style="text-align:center;">
        <div class="serv-icon" style="margin:0 auto 16px; background:rgba(255,209,0,.18); color:#B89500;">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3 7h7l-5.5 4 2 7L12 16l-6.5 4 2-7L2 9h7z"/></svg>
        </div>
        <h3><?= e($b['title']) ?></h3>
        <p><?= e($b['desc']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">O que oferecemos</div>
      <h2 class="section-title">Serviços Croácia Guindastes</h2>
      <div class="title-rule"></div>
    </div>
    <div class="serv-grid">
      <?php
      $servicosGd = [
        ['icon' => 'crane', 'titulo' => 'Fabricação de Carrocerias', 'desc' => 'Carrocerias projetadas para integrar perfeitamente com guindastes Palfinger. Aço 9450, soldas MIG e pintura eletrostática.'],
        ['icon' => 'gear',  'titulo' => 'Integração de Guindastes',  'desc' => 'Instalação e ajuste em caminhões diversos com homologação completa.'],
        ['icon' => 'box',   'titulo' => 'Peças e Acessórios',         'desc' => 'Estoque de peças originais Palfinger e acessórios para sua operação.'],
      ];
      foreach ($servicosGd as $servico) include __DIR__ . '/../includes/card-servico.php';
      ?>
    </div>
  </div>
</section>

<section class="cta-yellow">
  <div class="container">
    <h2>Solicite um orçamento <span class="palfinger-wordmark" style="font-size:18px; padding:6px 14px; vertical-align:middle;">PALFINGER</span></h2>
    <p>Atendimento técnico especializado para sua operação em Mato Grosso, Mato Grosso do Sul, Rondônia e Acre.</p>
    <div style="margin-top:32px; display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
      <a href="<?= e(whatsapp_link('gd')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">
        <svg width="18" height="18" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.717.315-.43.444-1.092 1.26-1.092 2.522 0 1.246.546 2.45 1.302 3.387 1.32 1.74 3.09 3.05 5.205 3.722.413.13 2.337.83 3.046.83.73 0 1.474-.287 1.92-.86.272-.345.44-.722.44-1.16 0-.157-.044-.302-.115-.43-.157-.302-2.408-1.336-2.794-1.522-.157-.058-.302-.072-.43-.072z"/><path d="M16.05 0C7.18 0 0 7.18 0 16.05c0 2.95.804 5.84 2.327 8.358L.05 32l7.91-2.077a16.044 16.044 0 0 0 8.09 2.18c8.87 0 16.05-7.18 16.05-16.05S24.92 0 16.05 0zm0 28.872c-2.4 0-4.752-.65-6.795-1.873l-.488-.288-5.04 1.32 1.345-4.91-.32-.51A13.234 13.234 0 0 1 2.834 16.05c0-7.298 5.94-13.237 13.238-13.237s13.237 5.94 13.237 13.237c0 7.298-5.939 13.237-13.237 13.237z"/></svg>
        WhatsApp Comercial
      </a>
      <a class="btn" style="border:2px solid var(--blue-deep); color:var(--blue-deep);" href="tel:+<?= e(EMPRESA_TELEFONE_RAW) ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/></svg>
        <?= e(EMPRESA_TELEFONE) ?>
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
