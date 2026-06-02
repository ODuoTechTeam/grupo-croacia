<?php
// includes/header.php
// Variáveis esperadas: $pageTitle, $pageDescription, $activeNav, $pageOgImage (opt), $canonicalUrl (opt)
$pageTitle       = $pageTitle       ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = $pageDescription ?? SITE_DESCRIPTION;
$activeNav       = $activeNav       ?? 'home';
// REQUEST_URI já inclui o subdiretório, então monto direto com host+REQUEST_URI (não usar BASE_URL aqui senão duplica em subpath)
$_proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$canonicalUrl    = $canonicalUrl    ?? ($_proto . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? ''));
$pageOgImage     = $pageOgImage     ?? asset('img/logo-croacia.png');

$navItems = [
    ['key' => 'home',         'label' => 'Home',         'url' => url('')],
    ['key' => 'sobre',        'label' => 'Sobre',        'url' => url('sobre')],
    ['key' => 'equipamentos', 'label' => 'Equipamentos', 'url' => url('equipamentos')],
    ['key' => 'guindastes',   'label' => 'Guindastes',   'url' => url('guindastes')],
    ['key' => 'servicos',     'label' => 'Serviços',     'url' => url('servicos')],
    ['key' => 'blog',         'label' => 'Blog',         'url' => url('blog')],
    ['key' => 'contato',      'label' => 'Contato',      'url' => url('contato')],
];
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<link rel="canonical" href="<?= e($canonicalUrl) ?>">

<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e($pageOgImage) ?>">
<meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
<meta name="twitter:card" content="summary_large_image">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "LocalBusiness",
      "name": "<?= e(UNIDADE_EQ_NOME) ?>",
      "image": "<?= e(asset('img/logo-croacia.png')) ?>",
      "telephone": "<?= e(UNIDADE_EQ_TEL) ?>",
      "email": "<?= e(UNIDADE_EQ_EMAIL) ?>",
      "address": { "@type": "PostalAddress", "streetAddress": "Rua Progresso, s/nr, Q05, L07", "addressLocality": "Cuiabá", "addressRegion": "MT", "postalCode": "78025-625", "addressCountry": "BR" },
      "url": "<?= e(BASE_URL) ?>"
    },
    {
      "@type": "LocalBusiness",
      "name": "<?= e(UNIDADE_GD_NOME) ?>",
      "image": "<?= e(asset('img/logo-croacia.png')) ?>",
      "telephone": "<?= e(UNIDADE_GD_TEL) ?>",
      "email": "<?= e(UNIDADE_GD_EMAIL) ?>",
      "address": { "@type": "PostalAddress", "streetAddress": "Rua Coxin, 11, Q05 — Coophamil", "addressLocality": "Cuiabá", "addressRegion": "MT", "postalCode": "78028-031", "addressCountry": "BR" },
      "url": "<?= e(BASE_URL) ?>/guindastes"
    }
  ]
}
</script>
</head>
<body>
<div class="top-bar"></div>
<header class="header" id="site-header">
  <div class="header-inner">
    <a href="<?= url('') ?>" class="logo" aria-label="<?= e(SITE_NAME) ?>">
      <img src="<?= asset('img/logo-croacia.png') ?>" alt="<?= e(SITE_NAME) ?>" class="logo-img">
    </a>
    <nav class="nav">
      <?php foreach ($navItems as $it): ?>
        <a href="<?= e($it['url']) ?>" class="<?= $activeNav === $it['key'] ? 'active' : '' ?>"><?= e($it['label']) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="header-cta">
      <a href="<?= e(whatsapp_link('eq')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm">
        <svg width="14" height="14" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M19.11 17.205c-.372 0-1.088 1.39-1.518 1.39a.63.63 0 0 1-.315-.1c-.802-.402-1.504-.817-2.163-1.447-.545-.516-1.146-1.29-1.46-1.963a.426.426 0 0 1-.073-.215c0-.33.99-.945.99-1.49 0-.143-.73-2.09-.832-2.335-.143-.372-.214-.487-.6-.487-.187 0-.36-.043-.53-.043-.302 0-.53.115-.717.315-.43.444-1.092 1.26-1.092 2.522 0 1.246.546 2.45 1.302 3.387 1.32 1.74 3.09 3.05 5.205 3.722.413.13 2.337.83 3.046.83.73 0 1.474-.287 1.92-.86.272-.345.44-.722.44-1.16 0-.157-.044-.302-.115-.43-.157-.302-2.408-1.336-2.794-1.522-.157-.058-.302-.072-.43-.072z"/><path d="M16.05 0C7.18 0 0 7.18 0 16.05c0 2.95.804 5.84 2.327 8.358L.05 32l7.91-2.077a16.044 16.044 0 0 0 8.09 2.18c8.87 0 16.05-7.18 16.05-16.05S24.92 0 16.05 0zm0 28.872c-2.4 0-4.752-.65-6.795-1.873l-.488-.288-5.04 1.32 1.345-4.91-.32-.51A13.234 13.234 0 0 1 2.834 16.05c0-7.298 5.94-13.237 13.238-13.237s13.237 5.94 13.237 13.237c0 7.298-5.939 13.237-13.237 13.237z"/></svg>
        Solicitar Orçamento
      </a>
      <button class="menu-toggle" id="menu-toggle" aria-label="Abrir menu">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      </button>
    </div>
  </div>
</header>

<div class="mobile-menu" id="mobile-menu">
  <button class="mobile-close" id="mobile-close" aria-label="Fechar menu">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
  </button>
  <?php foreach ($navItems as $it): ?>
    <a href="<?= e($it['url']) ?>"><?= e($it['label']) ?></a>
  <?php endforeach; ?>
</div>
