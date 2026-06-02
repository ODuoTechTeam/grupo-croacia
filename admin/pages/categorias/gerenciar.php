<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$tab = in_array($_GET['tab'] ?? '', ['equipamentos','guindastes','blog'], true) ? $_GET['tab'] : 'equipamentos';

$tableMap = [
    'equipamentos' => ['table' => 'categorias_equipamentos', 'fkTable' => 'equipamentos', 'fk' => 'categoria_id'],
    'guindastes'   => ['table' => 'categorias_guindastes',   'fkTable' => 'guindastes',   'fk' => 'categoria_id'],
    'blog'         => ['table' => 'categorias_blog',         'fkTable' => 'blog_posts',   'fk' => 'categoria_id'],
];
$cfg = $tableMap[$tab];

// Edição (form)
$editId = (int)($_GET['id'] ?? 0);
$editing = ['id'=>0,'nome'=>'','slug'=>'','ordem'=>0,'tipo'=>'linha_profissional'];
if ($editId) {
    $stmt = $pdo->prepare("SELECT * FROM {$cfg['table']} WHERE id = ?");
    $stmt->execute([$editId]);
    $row = $stmt->fetch();
    if ($row) $editing = array_merge($editing, $row);
}

$cats = $pdo->query("SELECT * FROM {$cfg['table']} ORDER BY " . ($tab === 'equipamentos' ? 'ordem, nome' : 'nome'))->fetchAll();

// Pega contagens vinculadas
$counts = [];
foreach ($cats as $c) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$cfg['fkTable']} WHERE {$cfg['fk']} = ?");
    $stmt->execute([$c['id']]);
    $counts[(int)$c['id']] = (int)$stmt->fetchColumn();
}

$adminTitle = 'Categorias';
$activeMenu = 'categorias';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2>Gerenciar Categorias</h2>

<div class="tabs-nav">
  <a href="<?= url('admin/?section=categorias&tab=equipamentos') ?>" class="<?= $tab === 'equipamentos' ? 'active' : '' ?>">Equipamentos</a>
  <a href="<?= url('admin/?section=categorias&tab=guindastes') ?>"   class="<?= $tab === 'guindastes'   ? 'active' : '' ?>">Guindastes</a>
  <a href="<?= url('admin/?section=categorias&tab=blog') ?>"         class="<?= $tab === 'blog'         ? 'active' : '' ?>">Blog</a>
</div>

<div style="display:grid; grid-template-columns: 360px 1fr; gap:24px; align-items:flex-start;">
  <form method="post" action="<?= url('admin/actions/categoria-action.php') ?>" class="admin-form-card" style="margin:0;">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="tab" value="<?= e($tab) ?>">
    <?php if ($editId): ?><input type="hidden" name="id" value="<?= (int)$editId ?>"><?php endif; ?>

    <h3 style="border-bottom: 2px solid var(--red); padding-bottom: 12px; display: inline-block;"><?= $editId ? 'Editar' : 'Nova' ?> Categoria</h3>
    <div class="form-field" style="margin-top:20px;">
      <label>Nome</label>
      <input id="cat-nome" name="nome" value="<?= e($editing['nome']) ?>" required>
    </div>
    <div class="form-field">
      <label>Slug</label>
      <input name="slug" data-slug-source="cat-nome" value="<?= e($editing['slug']) ?>">
    </div>
    <?php if ($tab === 'equipamentos'): ?>
      <div class="form-field">
        <label>Linha</label>
        <select name="tipo">
          <option value="linha_profissional" <?= ($editing['tipo'] ?? '') === 'linha_profissional' ? 'selected' : '' ?>>Linha Profissional</option>
          <option value="linha_leve"         <?= ($editing['tipo'] ?? '') === 'linha_leve'         ? 'selected' : '' ?>>Linha Leve</option>
        </select>
      </div>
      <div class="form-field">
        <label>Ordem</label>
        <input type="number" name="ordem" value="<?= (int)$editing['ordem'] ?>">
      </div>
    <?php elseif ($tab === 'guindastes'): ?>
      <div class="form-field">
        <label>Ordem</label>
        <input type="number" name="ordem" value="<?= (int)$editing['ordem'] ?>">
      </div>
    <?php endif; ?>
    <div class="form-actions" style="margin-top:16px;">
      <?php if ($editId): ?><a href="<?= url('admin/?section=categorias&tab=' . urlencode($tab)) ?>" class="btn btn-outline-red btn-sm">Cancelar</a><?php endif; ?>
      <button type="submit" class="btn btn-primary btn-sm"><?= $editId ? 'Atualizar' : 'Adicionar' ?></button>
    </div>
  </form>

  <div class="admin-table-wrap" style="margin:0;">
    <table class="admin-table">
      <thead><tr><th>Nome</th><th>Slug</th><th>Itens</th><th style="width:120px;">Ações</th></tr></thead>
      <tbody>
        <?php if ($cats): foreach ($cats as $c): ?>
          <tr>
            <td style="font-weight:600;"><?= e($c['nome']) ?></td>
            <td style="color:var(--gray-mid); font-family:ui-monospace,monospace; font-size:12px;"><?= e($c['slug']) ?></td>
            <td><?= (int)$counts[(int)$c['id']] ?></td>
            <td>
              <div class="row-actions">
                <a href="<?= url('admin/?section=categorias&tab=' . urlencode($tab) . '&id=' . (int)$c['id']) ?>" title="Editar">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </a>
                <?php if ((int)$counts[(int)$c['id']] === 0): ?>
                  <form method="post" action="<?= url('admin/actions/categoria-action.php') ?>" style="display:inline;" data-confirm="Excluir esta categoria?">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="tab" value="<?= e($tab) ?>">
                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                    <button type="submit" class="del" title="Excluir">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; else: ?>
          <tr><td colspan="4" class="empty">Nenhuma categoria.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
