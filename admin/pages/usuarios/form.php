<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$id = (int)($_GET['id'] ?? 0);
$item = ['id'=>0,'nome'=>'','email'=>'','role'=>'editor'];
if ($id) {
    $stmt = $pdo->prepare('SELECT id, nome, email, role FROM usuarios WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) $item = $row;
}

$adminTitle = $id ? 'Editar Usuário' : 'Novo Usuário';
$activeMenu = 'usuarios';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span><?= $id ? 'Editar' : 'Novo' ?> Usuário</span>
  <span class="actions">
    <a href="<?= url('admin/?section=usuarios') ?>" class="btn btn-outline-red btn-sm">← Voltar</a>
  </span>
</h2>

<form method="post" action="<?= url('admin/actions/user-action.php') ?>" class="admin-form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save">
  <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

  <div class="form-section">
    <h3>Dados do Usuário</h3>
    <div class="form-row">
      <div class="form-field">
        <label>Nome completo</label>
        <input name="nome" value="<?= e($item['nome']) ?>" required maxlength="100" placeholder="Ex: João Silva">
      </div>
      <div class="form-field">
        <label>Email</label>
        <input type="email" name="email" value="<?= e($item['email']) ?>" required maxlength="150" placeholder="usuario@grupocroacia.com.br">
      </div>
    </div>
    <div class="form-field">
      <label>Papel</label>
      <select name="role">
        <option value="editor" <?= $item['role'] === 'editor' ? 'selected' : '' ?>>Editor — gerencia conteúdo</option>
        <option value="admin"  <?= $item['role'] === 'admin'  ? 'selected' : '' ?>>Administrador — acesso total</option>
      </select>
    </div>
  </div>

  <div class="form-section">
    <h3><?= $id ? 'Alterar Senha (opcional)' : 'Senha' ?></h3>
    <?php if ($id): ?>
      <p class="form-sub" style="margin-bottom:16px; color:var(--gray-mid); font-size:13px;">Deixe em branco para manter a senha atual.</p>
    <?php endif; ?>
    <div class="form-row">
      <div class="form-field">
        <label>Senha</label>
        <input type="password" name="senha" <?= $id ? '' : 'required' ?> minlength="8" placeholder="Mínimo 8 caracteres">
      </div>
      <div class="form-field">
        <label>Confirmar senha</label>
        <input type="password" name="senha2" <?= $id ? '' : 'required' ?> minlength="8" placeholder="Repita a senha">
      </div>
    </div>
  </div>

  <div class="form-actions">
    <a href="<?= url('admin/?section=usuarios') ?>" class="btn btn-outline-red">Cancelar</a>
    <button type="submit" class="btn btn-primary">Salvar Usuário</button>
  </div>
</form>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
