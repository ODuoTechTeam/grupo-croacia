<?php
// pages/home.php
$pageTitle       = SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = SITE_DESCRIPTION;
$activeNav       = 'home';

// Equipamentos em destaque
$equipDestaques = $pdo->query("
    SELECT e.*, c.nome AS categoria_nome, c.slug AS categoria_slug
      FROM equipamentos e
      LEFT JOIN categorias_equipamentos c ON c.id = e.categoria_id
     WHERE e.ativo = 1 AND e.destaque = 1
     ORDER BY e.created_at DESC
     LIMIT 8
")->fetchAll();

// Últimos posts publicados
$ultimosPosts = $pdo->query("
    SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug
      FROM blog_posts p
      LEFT JOIN categorias_blog c ON c.id = p.categoria_id
     WHERE p.publicado = 1
     ORDER BY p.created_at DESC
     LIMIT 3
")->fetchAll();

// Totais para hero stats
$totalEquip = (int)$pdo->query('SELECT COUNT(*) FROM equipamentos WHERE ativo = 1')->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-silhouette"></div>
  <div class="hero-grid">
    <div>
      <span class="hero-badge">
        <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#FF6076;"></span>
        Mais de 30 anos de experiência
      </span>
      <h1>Locação de equipamentos pesados  e leves em <span class="accent">MATO GROSSO</span>.</h1>
      <p class="lead">
        Frota completa para construção civil e representante exclusivo Palfinger em guindastes articulados na região centro-oeste há mais de 30 anos.
      </p>
      <div class="hero-actions">
        <a href="<?= e(whatsapp_link('eq')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">
          <svg width="18" height="18" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.717.315-.43.444-1.092 1.26-1.092 2.522 0 1.246.546 2.45 1.302 3.387 1.32 1.74 3.09 3.05 5.205 3.722.413.13 2.337.83 3.046.83.73 0 1.474-.287 1.92-.86.272-.345.44-.722.44-1.16 0-.157-.044-.302-.115-.43-.157-.302-2.408-1.336-2.794-1.522-.157-.058-.302-.072-.43-.072z"/><path d="M16.05 0C7.18 0 0 7.18 0 16.05c0 2.95.804 5.84 2.327 8.358L.05 32l7.91-2.077a16.044 16.044 0 0 0 8.09 2.18c8.87 0 16.05-7.18 16.05-16.05S24.92 0 16.05 0zm0 28.872c-2.4 0-4.752-.65-6.795-1.873l-.488-.288-5.04 1.32 1.345-4.91-.32-.51A13.234 13.234 0 0 1 2.834 16.05c0-7.298 5.94-13.237 13.238-13.237s13.237 5.94 13.237 13.237c0 7.298-5.939 13.237-13.237 13.237z"/></svg>
          Chamar no WhatsApp
        </a>
        <a href="<?= url('equipamentos') ?>" class="btn btn-outline-hero">
          Ver Equipamentos
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
      <ul class="hero-checklist">
        <li>Entrega rápida</li>
        <li>Equipamentos revisados</li>
        <li>NR-18 em todos os itens</li>
        <li>Atendimento humano</li>
      </ul>
    </div>
    <div class="hero-card-stack" aria-hidden="true">
      <div class="hero-card c1">
        <h4>Frota Disponível</h4>
        <div class="label">Compactador de Solo</div>
        <div class="meta"><span>Em estoque</span><span>Cuiabá</span></div>
      </div>
      <div class="hero-card c2">
        <h4>Destaque · Palfinger</h4>
        <div class="label">PK 36002 EH</div>
        <div class="meta"><span>Articulado</span><span>36 t·m</span></div>
      </div>
      <div class="hero-card c3">
        <h4>Locação rápida</h4>
        <div class="label">Resposta em 2h</div>
        <div class="meta"><span>Orçamento</span><span>WhatsApp</span></div>
      </div>
    </div>
  </div>
</section>

<!-- Unidades -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Nossas Unidades</div>
      <h2 class="section-title">Duas empresas, uma tradição de qualidade.</h2>
      <p class="kicker">O Grupo Croácia opera sob duas frentes complementares para atender o setor de construção em todo o estado.</p>
    </div>
    <div class="unidades">
      <a href="<?= url('equipamentos') ?>" class="unidade-card" style="text-decoration:none;">
        <div class="unidade-bg eq" data-label="// croácia equipamentos · imagem"></div>
        <div class="unidade-content">
          <span class="unidade-tag">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="6" width="14" height="11" rx="1"/><path d="M15 9h4l3 4v4h-7"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/></svg>
            Locação & Venda
          </span>
          <h3>Croácia Equipamentos</h3>
          <p>Locação e venda de equipamentos para construção civil — betoneiras, compactadores, andaimes, geradores e ferramentaria.</p>
          <div class="unidade-actions">
            <span class="btn btn-primary btn-sm">Ver Equipamentos <span class="unidade-arrow">→</span></span>
          </div>
        </div>
      </a>
      <a href="<?= url('guindastes') ?>" class="unidade-card" style="text-decoration:none;">
        <div class="unidade-bg gd" data-label="// croácia guindastes · imagem"></div>
        <div class="unidade-content">
          <span class="unidade-tag gd">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V5l16 4-16-4M5 9h6M9 21h-4M9 21v-6h4v6"/></svg>
            Representante Palfinger
          </span>
          <h3>Croácia Guindastes</h3>
          <p>Guindastes articulados Palfinger para venda, locação e operações especiais. Suporte técnico autorizado em Mato Grosso.</p>
          <div class="unidade-actions">
            <span class="btn btn-primary btn-sm">Ver Guindastes <span class="unidade-arrow">→</span></span>
          </div>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- Equipamentos em Destaque -->
<?php if ($equipDestaques): ?>
<section class="section section--gray">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Catálogo</div>
      <h2 class="section-title">Equipamentos em Destaque</h2>
      <div class="title-rule"></div>
    </div>
    <div class="equip-grid">
      <?php foreach ($equipDestaques as $equip) include __DIR__ . '/../includes/card-equipamento.php'; ?>
    </div>
    <div style="text-align:center; margin-top:48px;">
      <a href="<?= url('equipamentos') ?>" class="btn btn-outline-red">
        Ver Todos os Equipamentos
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Diferenciais -->
<section class="section section--dark">
  <div class="container">
    <div class="section-head section-head--dark">
      <div class="eyebrow eyebrow--dark">Por que escolher</div>
      <h2 class="section-title">Por que escolher o Grupo Croácia?</h2>
      <p class="kicker">Tradição construída obra a obra, parceria a parceria, há três décadas.</p>
    </div>
    <div class="diff-grid">
      <div class="diff-card">
        <div class="diff-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/></svg></div>
        <h3>+30 Anos</h3>
        <p>Três décadas atendendo o mercado mato-grossense com tradição e confiança.</p>
      </div>
      <div class="diff-card">
        <div class="diff-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l4 7 5-9 5 9 4-7v12H3z"/></svg></div>
        <h3>Palfinger</h3>
        <p>Representante exclusivo Palfinger em guindastes articulados na região.</p>
      </div>
      <div class="diff-card">
        <div class="diff-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8-5-5 8-8z"/><path d="M9 11L4 16l4 4 5-5"/></svg></div>
        <h3>Manutenção</h3>
        <p>Equipe técnica própria com peças originais e suporte rápido em campo.</p>
      </div>
      <div class="diff-card">
        <div class="diff-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
        <h3>Consultivo</h3>
        <p>Atendimento próximo: indicamos o equipamento certo para sua obra.</p>
      </div>
    </div>
  </div>
</section>

<!-- Serviços -->
<section class="section">
  <div class="container">
    <div class="serv-head">
      <div class="serv-head-text">
        <div class="eyebrow eyebrow--dot">O que fazemos</div>
        <h2 class="serv-head-title">Soluções completas para a sua obra.</h2>
      </div>
      <a href="<?= url('servicos') ?>" class="serv-head-link">
        Ver todos os serviços
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>
    <div class="serv-photo-grid">
      <?php
      $servicos = [
        ['img' => 'equipamentos.png', 'titulo' => 'Locação de Equipamentos', 'desc' => 'Frota completa para construção civil com manutenção em dia e entrega rápida em Cuiabá e região.', 'link' => url('equipamentos')],
        ['img' => 'linha-pk.avif',    'titulo' => 'Guindastes Palfinger',    'desc' => 'Venda, locação e suporte técnico autorizado da linha Palfinger de guindastes articulados.', 'link' => url('guindastes')],
        ['img' => 'linha-md.avif',    'titulo' => 'Manutenção e Restauração','desc' => 'Equipe técnica especializada com peças originais e atendimento em campo para sua frota.',     'link' => url('servicos')],
      ];
      foreach ($servicos as $servico): ?>
        <a class="serv-photo-card" href="<?= e($servico['link']) ?>">
          <div class="serv-photo-img" style="background-image:url('<?= asset('img/' . $servico['img']) ?>')"></div>
          <div class="serv-photo-body">
            <h3><?= e($servico['titulo']) ?></h3>
            <p><?= e($servico['desc']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Blog -->
<?php if ($ultimosPosts): ?>
<section class="section section--gray">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Blog</div>
      <h2 class="section-title">Notícias e artigos do grupo</h2>
      <div class="title-rule"></div>
    </div>
    <div class="blog-grid">
      <?php foreach ($ultimosPosts as $post) include __DIR__ . '/../includes/card-blog.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
include __DIR__ . '/../includes/cta-section.php';
include __DIR__ . '/../includes/footer.php';
