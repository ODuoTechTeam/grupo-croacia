<?php
require_once __DIR__ . '/../../config/auth.php';
admin_require_login();

$user = admin_user();
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate($_POST['_csrf'] ?? '')) {
        $alert = ['type'=>'error','msg'=>'Sessão expirada.'];
    } else {
        $atual = $_POST['atual'] ?? '';
        $nova  = $_POST['nova']  ?? '';
        $nova2 = $_POST['nova2'] ?? '';

        $stmt = $pdo->prepare('SELECT senha FROM usuarios WHERE id = ?');
        $stmt->execute([$user['id']]);
        $hash = $stmt->fetchColumn();
        if (!$hash || !password_verify($atual, $hash)) {
            $alert = ['type'=>'error','msg'=>'Senha atual incorreta.'];
        } elseif (mb_strlen($nova) < 8) {
            $alert = ['type'=>'error','msg'=>'A nova senha deve ter pelo menos 8 caracteres.'];
        } elseif ($nova !== $nova2) {
            $alert = ['type'=>'error','msg'=>'As senhas não coincidem.'];
        } else {
            $newHash = password_hash($nova, PASSWORD_BCRYPT, ['cost'=>10]);
            $pdo->prepare('UPDATE usuarios SET senha = ? WHERE id = ?')->execute([$newHash, $user['id']]);
            $alert = ['type'=>'success','msg'=>'Senha atualizada com sucesso.'];
        }
    }
}

$adminTitle = 'Configurações';
$activeMenu = 'configuracoes';
include __DIR__ . '/../includes/admin-header.php';
?>
<h2>Conta</h2>

<div class="admin-form-card" style="max-width:520px;">
  <h3>Trocar senha</h3>
  <?php if ($alert): ?><div class="alert alert-<?= e($alert['type']) ?>" style="margin-bottom:16px;"><?= e($alert['msg']) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <div class="form-field"><label>Senha atual</label><input type="password" name="atual" required></div>
    <div class="form-field"><label>Nova senha</label><input type="password" name="nova" required minlength="8"></div>
    <div class="form-field"><label>Confirmar nova senha</label><input type="password" name="nova2" required minlength="8"></div>
    <button type="submit" class="btn btn-primary">Atualizar senha</button>
  </form>
</div>

<div class="admin-form-card" style="max-width:520px; margin-top:24px;">
  <h3>Conta logada</h3>
  <p style="line-height:1.8; color:var(--gray-mid);">
    <strong style="color:var(--black-soft);">Nome:</strong> <?= e($user['nome'] ?? '') ?><br>
    <strong style="color:var(--black-soft);">Email:</strong> <?= e($user['email'] ?? '') ?><br>
    <strong style="color:var(--black-soft);">Papel:</strong> <?= e(ucfirst($user['role'] ?? 'admin')) ?>
  </p>
</div>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
