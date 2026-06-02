<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$busca = trim($_GET['q'] ?? '');
$pg = max(1, (int)($_GET['p'] ?? 1));
$perPage = 20;
$offset = ($pg - 1) * $perPage;

$where = ['1=1']; $params = [];
if ($busca !== '') { $where[] = '(nome LIKE :q OR email LIKE :q)'; $params[':q'] = '%' . $busca . '%'; }
$whereSql = implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE {$whereSql}");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT id, nome, email, role, created_at FROM usuarios WHERE {$whereSql} ORDER BY id ASC LIMIT {$perPage} OFFSET {$offset}");
$stmt->execute($params);
$itens = $stmt->fetchAll();

$me = admin_user();

$adminTitle = 'Usuários';
$activeMenu = 'usuarios';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span>Usuários do Painel</span>
  <span class="actions">
    <a href="<?= url('admin/?section=usuario-form') ?>" class="btn btn-primary btn-sm">+ Novo Usuário</a>
  </span>
</h2>

<form method="get" class="admin-filters" action="<?= url('admin/') ?>">
  <input type="hidden" name="section" value="usuarios">
  <input type="search" name="q" placeholder="Buscar por nome ou email…" value="<?= e($busca) ?>">
  <button type="submit" class="btn btn-outline-red btn-sm">Filtrar</button>
</form>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th></th><th>Nome</th><th>Email</th><th>Papel</th><th>Cadastrado em</th><th style="width:120px;">Ações</th></tr></thead>
    <tbody>
      <?php if ($itens): foreach ($itens as $u): ?>
        <tr>
          <td>
            <div class="avatar" style="width:36px; height:36px; background:var(--red); color:white; border-radius:50%; display:grid; place-items:center; font-weight:700; font-size:13px;">
              <?= e(mb_strtoupper(mb_substr($u['nome'], 0, 1))) ?>
            </div>
          </td>
          <td style="font-weight:600;">
            <?= e($u['nome']) ?>
            <?php if ((int)$u['id'] === (int)$me['id']): ?>
              <span class="status-badge ativo" style="margin-left:8px;">Você</span>
            <?php endif; ?>
          </td>
          <td><?= e($u['email']) ?></td>
          <td><span class="status-badge <?= $u['role'] === 'admin' ? 'featured' : 'ativo' ?>"><?= e(ucfirst($u['role'])) ?></span></td>
          <td style="color:var(--gray-mid);"><?= e(format_date_br($u['created_at'])) ?></td>
          <td>
            <div class="row-actions">
              <a href="<?= url('admin/?section=usuario-form&id=' . (int)$u['id']) ?>" title="Editar">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
              </a>
              <?php if ((int)$u['id'] !== (int)$me['id']): ?>
                <form method="post" action="<?= url('admin/actions/user-action.php') ?>" style="display:inline;" data-confirm="Excluir este usuário?">
                  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                  <button type="submit" class="del" title="Excluir">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                  </button>
                </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="6" class="empty">Nenhum usuário encontrado.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php
if ($totalPages > 1) {
    $currentPage = $pg;
    $qs = array_filter(['section'=>'usuarios','q'=>$busca]);
    $baseUrl = url('admin/') . '?' . http_build_query($qs);
    include __DIR__ . '/../../../includes/pagination.php';
}
include __DIR__ . '/../../includes/admin-footer.php';
