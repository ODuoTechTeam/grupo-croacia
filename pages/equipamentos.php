<?php
// pages/equipamentos.php
$pageTitle       = 'Equipamentos — ' . SITE_NAME;
$pageDescription = 'Frota completa para construção civil em Mato Grosso. Locação e venda de equipamentos para obras de todos os portes.';
$activeNav       = 'equipamentos';

$catFilter  = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['cat']  ?? ''));
$tipoFilter = in_array($_GET['tipo'] ?? '', ['locacao','venda','ambos'], true) ? $_GET['tipo'] : '';
$busca      = trim($_GET['q'] ?? '');
$pg         = max(1, (int)($_GET['p'] ?? 1));
$perPage    = 12;
$offset     = ($pg - 1) * $perPage;

// Categorias para tabs
$categorias = $pdo->query('SELECT * FROM categorias_equipamentos WHERE ativo = 1 ORDER BY ordem, nome')->fetchAll();

// WHERE dinâmico
$where  = ['e.ativo = 1'];
$params = [];
if ($catFilter) {
    $where[] = 'c.slug = :cat';
    $params[':cat'] = $catFilter;
}
if ($tipoFilter) {
    $where[] = 'e.tipo = :tipo';
    $params[':tipo'] = $tipoFilter;
}
if ($busca !== '') {
    $where[] = '(e.nome LIKE :q OR e.descricao LIKE :q)';
    $params[':q'] = '%' . $busca . '%';
}
$whereSql = 'WHERE ' . implode(' AND ', $where);

// Total
$stmt = $pdo->prepare("
    SELECT COUNT(*)
      FROM equipamentos e
      LEFT JOIN categorias_equipamentos c ON c.id = e.categoria_id
    {$whereSql}
");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
if ($pg > $totalPages) $pg = $totalPages;

// Página de resultados
$stmt = $pdo->prepare("
    SELECT e.*, c.nome AS categoria_nome, c.slug AS categoria_slug
      FROM equipamentos e
      LEFT JOIN categorias_equipamentos c ON c.id = e.categoria_id
    {$whereSql}
    ORDER BY e.destaque DESC, e.created_at DESC
    LIMIT {$perPage} OFFSET {$offset}
");
$stmt->execute($params);
$itens = $stmt->fetchAll();

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Equipamentos'],
];

// URL base para paginação preservando filtros
$qs = array_filter([
    'page' => 'equipamentos',
    'cat'  => $catFilter,
    'tipo' => $tipoFilter,
    'q'    => $busca,
]);
$baseUrl = url('') . '/?' . http_build_query($qs);

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
    <h1>Nossos Equipamentos</h1>
    <p>Frota completa para construção civil em Mato Grosso. Locação e venda com manutenção em dia e suporte técnico próprio.</p>
  </div>
</section>

<div class="filter-bar">
  <div class="filter-bar-inner">
    <div class="filter-pills">
      <a href="<?= url('equipamentos') ?>" class="filter-pill <?= $catFilter === '' ? 'active' : '' ?>">Todos</a>
      <?php foreach ($categorias as $cat): ?>
        <a href="<?= url('equipamentos?cat=' . urlencode($cat['slug'])) ?>" class="filter-pill <?= $catFilter === $cat['slug'] ? 'active' : '' ?>"><?= e($cat['nome']) ?></a>
      <?php endforeach; ?>
    </div>
    <form method="get" action="<?= url('') ?>" class="search-box">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
      <input type="hidden" name="page" value="equipamentos">
      <?php if ($catFilter): ?><input type="hidden" name="cat" value="<?= e($catFilter) ?>"><?php endif; ?>
      <input type="search" name="q" placeholder="Buscar equipamento…" value="<?= e($busca) ?>">
    </form>
  </div>
</div>

<section class="section section--gray" style="padding-top:48px;">
  <div class="container">
    <div style="margin-bottom:24px; color:var(--gray-mid); font-size:14px;">
      Mostrando <b style="color:var(--black-soft);"><?= $total ?></b> equipamento(s)<?= $busca ? ' para "' . e($busca) . '"' : '' ?>
    </div>
    <?php if ($itens): ?>
      <div class="equip-grid">
        <?php foreach ($itens as $equip) include __DIR__ . '/../includes/card-equipamento.php'; ?>
      </div>
      <?php
        $currentPage = $pg;
        include __DIR__ . '/../includes/pagination.php';
      ?>
    <?php else: ?>
      <div style="text-align:center; padding:80px; color:var(--gray-mid);">Nenhum equipamento encontrado.</div>
    <?php endif; ?>
  </div>
</section>

<?php
include __DIR__ . '/../includes/cta-section.php';
include __DIR__ . '/../includes/footer.php';
