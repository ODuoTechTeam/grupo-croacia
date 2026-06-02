<?php
// pages/sobre.php
$pageTitle       = 'Sobre o Grupo Croácia — ' . SITE_TAGLINE;
$pageDescription = 'Mais de três décadas construindo soluções para o setor de equipamentos pesados em Mato Grosso. Tradição construída obra a obra.';
$activeNav       = 'sobre';

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Sobre'],
];

$marcos = [
    ['year'=>'1995','title'=>'Fundação','desc'=>'Croácia Equipamentos abre suas portas em Cuiabá com foco em locação de equipamentos para construção civil.'],
    ['year'=>'2003','title'=>'Crescimento em MT','desc'=>'Frota expande para atender obras de infraestrutura no interior do estado, consolidando a presença regional.'],
    ['year'=>'2014','title'=>'Representação Palfinger','desc'=>'Conquista da representação exclusiva Palfinger para Mato Grosso, marco da entrada no setor de guindastes articulados.'],
    ['year'=>'2018','title'=>'Nasce Croácia Guindastes','desc'=>'Spin-off dedicado à venda, locação e suporte técnico autorizado da linha Palfinger.'],
    ['year'=>'2024','title'=>'Expansão Centro-Oeste','desc'=>'Cobertura ampliada para MS, RO e AC. Investimento em treinamento técnico e novas unidades de apoio.'],
];

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
    <h1>Sobre o Grupo Croácia</h1>
    <p>Mais de três décadas construindo soluções para o setor de equipamentos pesados em Mato Grosso. Tradição construída obra a obra.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Quem somos</div>
      <h2 class="section-title">Há mais de 30 anos no centro-oeste</h2>
      <div class="title-rule"></div>
    </div>
    <div class="about-text">
      <p>Há mais de <strong>30 anos no mercado mato-grossense</strong>, o Grupo Croácia se consolidou através do pioneirismo, qualidade de produtos e atendimento. Unindo a <strong>Croácia Equipamentos</strong> (locação/venda de máquinas para construção civil) com a <strong>Croácia Guindastes</strong> (representante exclusivo Palfinger), oferecemos soluções completas para construção, agronegócio e indústria.</p>
    </div>
  </div>
</section>

<section class="section section--gray">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Nossa história</div>
      <h2 class="section-title">Linha do Tempo</h2>
      <div class="title-rule"></div>
    </div>
    <div class="timeline">
      <?php foreach ($marcos as $m): ?>
        <div class="timeline-item">
          <div class="timeline-dot"></div>
          <div class="timeline-year"><?= e($m['year']) ?></div>
          <div class="timeline-title"><?= e($m['title']) ?></div>
          <div class="timeline-desc"><?= e($m['desc']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Nossa estrutura</div>
      <h2 class="section-title">Galeria</h2>
    </div>
    <div class="gallery">
      <div class="gallery-item"><span class="ph-tag">// fachada · cuiabá</span></div>
      <div class="gallery-item"><span class="ph-tag">// pátio frota</span></div>
      <div class="gallery-item"><span class="ph-tag">// oficina</span></div>
      <div class="gallery-item"><span class="ph-tag">// guindastes em operação</span></div>
      <div class="gallery-item"><span class="ph-tag">// equipe técnica</span></div>
      <div class="gallery-item"><span class="ph-tag">// showroom palfinger</span></div>
    </div>
  </div>
</section>

<section class="section section--gray">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">Nossas Unidades</div>
      <h2 class="section-title">Duas empresas, uma tradição</h2>
    </div>
    <div class="unidades">
      <a href="<?= url('equipamentos') ?>" class="unidade-card" style="text-decoration:none;">
        <div class="unidade-bg eq" data-label="// croácia equipamentos"></div>
        <div class="unidade-content">
          <span class="unidade-tag">Locação & Venda</span>
          <h3>Croácia Equipamentos</h3>
          <p>Locação e venda de equipamentos para construção civil — betoneiras, compactadores, andaimes, geradores e ferramentaria.</p>
          <div class="unidade-actions">
            <span class="btn btn-primary btn-sm">Ver Equipamentos <span class="unidade-arrow">→</span></span>
          </div>
        </div>
      </a>
      <a href="<?= url('guindastes') ?>" class="unidade-card" style="text-decoration:none;">
        <div class="unidade-bg gd" data-label="// croácia guindastes"></div>
        <div class="unidade-content">
          <span class="unidade-tag gd">Representante Palfinger</span>
          <h3>Croácia Guindastes</h3>
          <p>Guindastes articulados Palfinger para venda, locação e operações especiais. Suporte técnico autorizado em MT, MS, RO e AC.</p>
          <div class="unidade-actions">
            <span class="btn btn-primary btn-sm">Ver Guindastes <span class="unidade-arrow">→</span></span>
          </div>
        </div>
      </a>
    </div>
  </div>
</section>

<?php
include __DIR__ . '/../includes/cta-section.php';
include __DIR__ . '/../includes/footer.php';
