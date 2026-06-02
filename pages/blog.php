<?php
// pages/blog.php
$pageTitle       = 'Blog — ' . SITE_NAME;
$pageDescription = 'Notícias, artigos técnicos e histórias do setor de equipamentos e guindastes em Mato Grosso.';
$activeNav       = 'blog';

$catFilter = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['cat'] ?? ''));
$busca     = trim($_GET['q'] ?? '');
$pg        = max(1, (int)($_GET['p'] ?? 1));
$perPage   = 5;
$offset    = ($pg - 1) * $perPage;

$where  = ['p.publicado = 1'];
$params = [];
if ($catFilter) {
    $where[] = 'c.slug = :cat';
    $params[':cat'] = $catFilter;
}
if ($busca !== '') {
    $where[] = '(p.titulo LIKE :q OR p.resumo LIKE :q OR p.tags LIKE :q)';
    $params[':q'] = '%' . $busca . '%';
}
$whereSql = 'WHERE ' . implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts p LEFT JOIN categorias_blog c ON c.id = p.categoria_id {$whereSql}");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("
    SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug
      FROM blog_posts p
      LEFT JOIN categorias_blog c ON c.id = p.categoria_id
    {$whereSql}
    ORDER BY p.created_at DESC
    LIMIT {$perPage} OFFSET {$offset}
");
$stmt->execute($params);
$posts = $stmt->fetchAll();

// Sidebar: categorias com contagem + posts recentes
$cats = $pdo->query("
    SELECT c.*, (SELECT COUNT(*) FROM blog_posts WHERE categoria_id = c.id AND publicado = 1) AS total
      FROM categorias_blog c
     WHERE c.ativo = 1
     ORDER BY c.nome
")->fetchAll();

$recentes = $pdo->query("
    SELECT p.id, p.titulo, p.slug, p.created_at, p.imagem_thumb
      FROM blog_posts p
     WHERE p.publicado = 1
     ORDER BY p.created_at DESC
     LIMIT 4
")->fetchAll();

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Blog'],
];

$qs = array_filter(['page'=>'blog','cat'=>$catFilter,'q'=>$busca]);
$baseUrl = url('') . '/?' . http_build_query($qs);
$currentPage = $pg;

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
    <h1>Blog do Grupo Croácia</h1>
    <p>Notícias, artigos técnicos e histórias do setor de equipamentos e guindastes em Mato Grosso.</p>
  </div>
</section>

<section class="section section--gray">
  <div class="container">
    <div class="blog-layout">
      <div>
        <?php if ($posts): ?>
          <div class="blog-list">
            <?php foreach ($posts as $post) {
              $variant = 'list';
              include __DIR__ . '/../includes/card-blog.php';
            } ?>
          </div>
          <?php include __DIR__ . '/../includes/pagination.php'; ?>
        <?php else: ?>
          <div style="background:white; padding:60px; text-align:center; color:var(--gray-mid); border-radius:8px; border:1px solid var(--gray-border);">Nenhum post encontrado.</div>
        <?php endif; ?>
      </div>
      <aside class="sidebar">
        <div class="sidebar-block">
          <h4>Buscar</h4>
          <form method="get" action="<?= url('') ?>" class="search-box" style="width:100%;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
            <input type="hidden" name="page" value="blog">
            <input type="search" name="q" placeholder="O que você procura?" style="width:100%;" value="<?= e($busca) ?>">
          </form>
        </div>
        <div class="sidebar-block">
          <h4>Categorias</h4>
          <ul>
            <li><a href="<?= url('blog') ?>" style="<?= $catFilter === '' ? 'color:var(--red);' : '' ?>">Todas <span><?= array_sum(array_column($cats, 'total')) ?></span></a></li>
            <?php foreach ($cats as $c): ?>
              <li><a href="<?= url('blog?cat=' . urlencode($c['slug'])) ?>" style="<?= $catFilter === $c['slug'] ? 'color:var(--red);' : '' ?>"><?= e($c['nome']) ?> <span>(<?= (int)$c['total'] ?>)</span></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php if ($recentes): ?>
        <div class="sidebar-block">
          <h4>Posts Recentes</h4>
          <div class="sidebar-recent">
            <?php foreach ($recentes as $r): ?>
              <a href="<?= url('post?slug=' . urlencode($r['slug'])) ?>">
                <div class="thumb">
                  <?php if (!empty($r['imagem_thumb'])): ?>
                    <img src="<?= e(upload_url('blog/' . $r['imagem_thumb'])) ?>" alt="">
                  <?php endif; ?>
                </div>
                <div>
                  <strong><?= e($r['titulo']) ?></strong>
                  <div class="date"><?= e(format_date_br($r['created_at'])) ?></div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
