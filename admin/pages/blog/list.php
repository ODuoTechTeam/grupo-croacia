<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$busca = trim($_GET['q'] ?? '');
$pg = max(1, (int)($_GET['p'] ?? 1));
$perPage = 15;
$offset = ($pg - 1) * $perPage;

$where = ['1=1']; $params = [];
if ($busca !== '') { $where[] = '(p.titulo LIKE :q OR p.tags LIKE :q)'; $params[':q'] = '%' . $busca . '%'; }
$whereSql = implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM blog_posts p WHERE {$whereSql}");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("
    SELECT p.*, c.nome AS cat_nome
      FROM blog_posts p
      LEFT JOIN categorias_blog c ON c.id = p.categoria_id
     WHERE {$whereSql}
     ORDER BY p.created_at DESC
     LIMIT {$perPage} OFFSET {$offset}
");
$stmt->execute($params);
$posts = $stmt->fetchAll();

$adminTitle = 'Blog';
$activeMenu = 'blog';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span>Posts do Blog</span>
  <span class="actions">
    <a href="<?= url('admin/?section=blog-form') ?>" class="btn btn-primary btn-sm">+ Novo Post</a>
  </span>
</h2>

<form method="get" class="admin-filters" action="<?= url('admin/') ?>">
  <input type="hidden" name="section" value="blog">
  <input type="search" name="q" placeholder="Buscar por título ou tag…" value="<?= e($busca) ?>">
  <button type="submit" class="btn btn-outline-red btn-sm">Filtrar</button>
</form>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Título</th><th>Categoria</th><th>Status</th><th>Criado em</th><th style="width:120px;">Ações</th></tr></thead>
    <tbody>
      <?php if ($posts): foreach ($posts as $p): ?>
        <tr>
          <td style="font-weight:600; max-width:420px;"><?= e($p['titulo']) ?></td>
          <td><?= e($p['cat_nome']) ?></td>
          <td><span class="status-badge <?= $p['publicado'] ? 'published' : 'draft' ?>"><?= $p['publicado'] ? 'Publicado' : 'Rascunho' ?></span></td>
          <td style="color:var(--gray-mid);"><?= e(format_date_br($p['created_at'])) ?></td>
          <td>
            <div class="row-actions">
              <a href="<?= url('admin/?section=blog-form&id=' . (int)$p['id']) ?>" title="Editar">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </a>
              <form method="post" action="<?= url('admin/actions/blog-action.php') ?>" style="display:inline;" data-confirm="Excluir este post?">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button type="submit" class="del" title="Excluir">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="5" class="empty">Nenhum post cadastrado.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php
if ($totalPages > 1) {
    $currentPage = $pg;
    $qs = array_filter(['section'=>'blog','q'=>$busca]);
    $baseUrl = url('admin/') . '?' . http_build_query($qs);
    include __DIR__ . '/../../../includes/pagination.php';
}
include __DIR__ . '/../../includes/admin-footer.php';
