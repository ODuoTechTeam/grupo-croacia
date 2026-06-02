<?php
// pages/servicos.php
$pageTitle       = 'Serviços — ' . SITE_NAME;
$pageDescription = 'Locação, venda, manutenção, fabricação de carrocerias, integração de guindastes e peças originais Palfinger.';
$activeNav       = 'servicos';

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Serviços'],
];

$servicos = [
    ['icon'=>'truck',  'titulo'=>'Locação de Equipamentos', 'desc'=>'Frota completa para construção civil. Locação por dia, semana ou contrato dedicado, com manutenção em dia e entrega rápida em Cuiabá e região.'],
    ['icon'=>'box',    'titulo'=>'Venda de Equipamentos',   'desc'=>'Venda de equipamentos novos, seminovos e revisados. Garantia de fábrica e suporte técnico próprio.'],
    ['icon'=>'gear',   'titulo'=>'Manutenção e Restauração','desc'=>'Equipe técnica especializada em manutenção preventiva e corretiva. Peças originais e atendimento em campo.'],
    ['icon'=>'wrench', 'titulo'=>'Fabricação de Carrocerias','desc'=>'Carrocerias em aço 9450 com soldas MIG e pintura eletrostática. Projetadas para integração perfeita com guindastes Palfinger.'],
    ['icon'=>'crane',  'titulo'=>'Integração de Guindastes','desc'=>'Instalação e ajuste de guindastes Palfinger em caminhões diversos com homologação completa.'],
    ['icon'=>'star',   'titulo'=>'Peças Originais Palfinger','desc'=>'Estoque de peças originais e acessórios Palfinger para sua operação no centro-oeste.'],
];

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
    <h1>Nossos Serviços</h1>
    <p>Tudo o que sua obra ou frota precisa em um só grupo: locação, venda, manutenção e suporte técnico Palfinger.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="serv-grid">
      <?php foreach ($servicos as $servico) include __DIR__ . '/../includes/card-servico.php'; ?>
    </div>
  </div>
</section>

<?php
include __DIR__ . '/../includes/cta-section.php';
include __DIR__ . '/../includes/footer.php';
