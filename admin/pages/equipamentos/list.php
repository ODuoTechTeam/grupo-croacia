<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$busca   = trim($_GET['q'] ?? '');
$catId   = (int)($_GET['cat'] ?? 0);
$pg      = max(1, (int)($_GET['p'] ?? 1));
$perPage = 15;
$offset  = ($pg - 1) * $perPage;

$where = ['1=1'];
$params = [];
if ($busca !== '') { $where[] = 'e.nome LIKE :q'; $params[':q'] = '%' . $busca . '%'; }
if ($catId)       { $where[] = 'e.categoria_id = :cat'; $params[':cat'] = $catId; }
$whereSql = implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM equipamentos e WHERE {$whereSql}");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("
    SELECT e.*, c.nome AS cat_nome
      FROM equipamentos e
      LEFT JOIN categorias_equipamentos c ON c.id = e.categoria_id
     WHERE {$whereSql}
     ORDER BY e.created_at DESC
     LIMIT {$perPage} OFFSET {$offset}
");
$stmt->execute($params);
$itens = $stmt->fetchAll();

$cats = $pdo->query('SELECT id, nome FROM categorias_equipamentos ORDER BY ordem, nome')->fetchAll();

$adminTitle = 'Equipamentos';
$activeMenu = 'equipamentos';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span>Cadastro de Equipamentos</span>
  <span class="actions">
    <a href="<?= url('admin/?section=equipamento-form') ?>" class="btn btn-primary btn-sm">+ Novo Equipamento</a>
  </span>
</h2>

<form method="get" class="admin-filters" action="<?= url('admin/') ?>">
  <input type="hidden" name="section" value="equipamentos">
  <input type="search" name="q" placeholder="Buscar por nome…" value="<?= e($busca) ?>">
  <select name="cat">
    <option value="">Todas categorias</option>
    <?php foreach ($cats as $c): ?>
      <option value="<?= (int)$c['id'] ?>" <?= $catId === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit" class="btn btn-outline-red btn-sm">Filtrar</button>
</form>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th></th><th>Nome</th><th>Categoria</th><th>Tipo</th><th>Destaque</th><th>Ativo</th><th style="width:120px;">Ações</th></tr>
    </thead>
    <tbody>
      <?php if ($itens): foreach ($itens as $e):
        $thumb = !empty($e['imagem_thumb']) ? upload_url('equipamentos/' . $e['imagem_thumb']) : '';
      ?>
        <tr>
          <td>
            <div class="thumb-img">
              <?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt=""><?php else: ?>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
              <?php endif; ?>
            </div>
          </td>
          <td style="font-weight:600;"><?= e($e['nome']) ?></td>
          <td><?= e($e['cat_nome']) ?></td>
          <td><?= e(['locacao'=>'Locação','venda'=>'Venda','ambos'=>'Locação e Venda'][$e['tipo']] ?? $e['tipo']) ?></td>
          <td><?= $e['destaque'] ? '<span class="status-badge featured">Destaque</span>' : '—' ?></td>
          <td><span class="status-badge <?= $e['ativo'] ? 'ativo' : 'inativo' ?>"><?= $e['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
          <td>
            <div class="row-actions">
              <a href="<?= url('admin/?section=equipamento-form&id=' . (int)$e['id']) ?>" title="Editar">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </a>
              <form method="post" action="<?= url('admin/actions/equipamento-action.php') ?>" style="display:inline;" data-confirm="Tem certeza que deseja excluir este equipamento?">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
                <button type="submit" class="del" title="Excluir">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="7" class="empty">Nenhum equipamento encontrado.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php
if ($totalPages > 1) {
    $currentPage = $pg;
    $qs = array_filter(['section'=>'equipamentos','q'=>$busca,'cat'=>$catId ?: '']);
    $baseUrl = url('admin/') . '?' . http_build_query($qs);
    include __DIR__ . '/../../../includes/pagination.php';
}
include __DIR__ . '/../../includes/admin-footer.php';
