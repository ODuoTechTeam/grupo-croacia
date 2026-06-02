<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$busca = trim($_GET['q'] ?? '');
$linha = in_array($_GET['linha'] ?? '', ['pk','md'], true) ? $_GET['linha'] : '';
$pg = max(1, (int)($_GET['p'] ?? 1));
$perPage = 15;
$offset = ($pg - 1) * $perPage;

$where = ['1=1']; $params = [];
if ($busca !== '') { $where[] = 'g.nome LIKE :q'; $params[':q'] = '%' . $busca . '%'; }
if ($linha)        { $where[] = 'g.linha = :ln'; $params[':ln'] = $linha; }
$whereSql = implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM guindastes g WHERE {$whereSql}");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("
    SELECT g.*, c.nome AS cat_nome
      FROM guindastes g
      LEFT JOIN categorias_guindastes c ON c.id = g.categoria_id
     WHERE {$whereSql}
     ORDER BY g.created_at DESC
     LIMIT {$perPage} OFFSET {$offset}
");
$stmt->execute($params);
$itens = $stmt->fetchAll();

$adminTitle = 'Guindastes';
$activeMenu = 'guindastes';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span>Cadastro de Guindastes</span>
  <span class="actions">
    <a href="<?= url('admin/?section=guindaste-form') ?>" class="btn btn-primary btn-sm">+ Novo Guindaste</a>
  </span>
</h2>

<form method="get" class="admin-filters" action="<?= url('admin/') ?>">
  <input type="hidden" name="section" value="guindastes">
  <input type="search" name="q" placeholder="Buscar por nome…" value="<?= e($busca) ?>">
  <select name="linha">
    <option value="">Todas linhas</option>
    <option value="pk" <?= $linha === 'pk' ? 'selected' : '' ?>>Linha PK</option>
    <option value="md" <?= $linha === 'md' ? 'selected' : '' ?>>Linha MD</option>
  </select>
  <button type="submit" class="btn btn-outline-red btn-sm">Filtrar</button>
</form>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th></th><th>Nome</th><th>Linha</th><th>Capacidade</th><th>Destaque</th><th>Ativo</th><th style="width:120px;">Ações</th></tr></thead>
    <tbody>
      <?php if ($itens): foreach ($itens as $g):
        $thumb = !empty($g['imagem_thumb']) ? upload_url('guindastes/' . $g['imagem_thumb']) : '';
      ?>
        <tr>
          <td><div class="thumb-img"><?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt=""><?php else: ?>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M5 21V5l16 4M5 9h6M9 21v-6h4v6"/></svg>
          <?php endif; ?></div></td>
          <td style="font-weight:600;"><?= e($g['nome']) ?></td>
          <td><?= e(strtoupper($g['linha'])) ?> · <?= e($g['cat_nome']) ?></td>
          <td><?= e($g['capacidade'] ?: '—') ?></td>
          <td><?= $g['destaque'] ? '<span class="status-badge featured">Destaque</span>' : '—' ?></td>
          <td><span class="status-badge <?= $g['ativo'] ? 'ativo' : 'inativo' ?>"><?= $g['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
          <td>
            <div class="row-actions">
              <a href="<?= url('admin/?section=guindaste-form&id=' . (int)$g['id']) ?>" title="Editar">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </a>
              <form method="post" action="<?= url('admin/actions/guindaste-action.php') ?>" style="display:inline;" data-confirm="Excluir este guindaste?">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                <button type="submit" class="del" title="Excluir">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="7" class="empty">Nenhum guindaste cadastrado.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php
if ($totalPages > 1) {
    $currentPage = $pg;
    $qs = array_filter(['section'=>'guindastes','q'=>$busca,'linha'=>$linha]);
    $baseUrl = url('admin/') . '?' . http_build_query($qs);
    include __DIR__ . '/../../../includes/pagination.php';
}
include __DIR__ . '/../../includes/admin-footer.php';
