<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$id = (int)($_GET['id'] ?? 0);
$item = ['id'=>0,'categoria_id'=>0,'nome'=>'','slug'=>'','descricao'=>'','especificacoes'=>'','imagem'=>'','imagem_thumb'=>'','destaque'=>0,'tipo'=>'locacao','ativo'=>1];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM equipamentos WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) $item = $row;
}
$cats = $pdo->query('SELECT id, nome FROM categorias_equipamentos WHERE ativo = 1 ORDER BY ordem, nome')->fetchAll();

$adminTitle = $id ? 'Editar Equipamento' : 'Novo Equipamento';
$activeMenu = 'equipamentos';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span><?= $id ? 'Editar' : 'Novo' ?> Equipamento</span>
  <span class="actions">
    <a href="<?= url('admin/?section=equipamentos') ?>" class="btn btn-outline-red btn-sm">← Voltar</a>
  </span>
</h2>

<form method="post" action="<?= url('admin/actions/equipamento-action.php') ?>" enctype="multipart/form-data" class="admin-form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save">
  <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

  <div class="form-section">
    <h3>Imagem principal</h3>
    <div class="dropzone">
      <?php if (!empty($item['imagem'])): ?>
        <img src="<?= e(upload_url('equipamentos/' . $item['imagem'])) ?>" class="preview" alt="">
      <?php endif; ?>
      <div class="arrow">⬆</div>
      <strong>Arraste a imagem aqui</strong>
      <div style="font-size:12px; margin-top:4px;" class="hint">ou clique para selecionar · PNG, JPG, WebP até 5MB</div>
      <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp">
    </div>
  </div>

  <div class="form-section">
    <h3>Informações Básicas</h3>
    <div class="form-row">
      <div class="form-field">
        <label>Nome</label>
        <input id="eq-nome" name="nome" value="<?= e($item['nome']) ?>" required maxlength="200" placeholder="Ex: Betoneira 400L">
      </div>
      <div class="form-field">
        <label>Slug (URL)</label>
        <input name="slug" data-slug-source="eq-nome" value="<?= e($item['slug']) ?>" placeholder="betoneira-400l" maxlength="200">
      </div>
    </div>
    <div class="form-row">
      <div class="form-field">
        <label>Categoria</label>
        <select name="categoria_id" required>
          <option value="">— selecione —</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= (int)$item['categoria_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-field">
        <label>Tipo</label>
        <select name="tipo">
          <option value="locacao" <?= $item['tipo'] === 'locacao' ? 'selected' : '' ?>>Locação</option>
          <option value="venda"   <?= $item['tipo'] === 'venda'   ? 'selected' : '' ?>>Venda</option>
          <option value="ambos"   <?= $item['tipo'] === 'ambos'   ? 'selected' : '' ?>>Locação e Venda</option>
        </select>
      </div>
    </div>
  </div>

  <div class="form-section">
    <h3>Conteúdo</h3>
    <div class="form-field">
      <label>Descrição</label>
      <textarea name="descricao" rows="4" placeholder="Descreva o equipamento, aplicações e diferenciais…"><?= e($item['descricao']) ?></textarea>
    </div>
    <div class="form-field">
      <label>Especificações Técnicas</label>
      <textarea name="especificacoes" rows="6" placeholder="Uma especificação por linha. Ex:&#10;Capacidade: 400L&#10;Motor: 2 HP&#10;Voltagem: 220V"><?= e($item['especificacoes']) ?></textarea>
    </div>
  </div>

  <div class="form-section">
    <h3>Visibilidade</h3>
    <div class="checkbox-row">
      <input type="checkbox" id="eq-destaque" name="destaque" value="1" <?= $item['destaque'] ? 'checked' : '' ?>>
      <label for="eq-destaque">Marcar como destaque (aparece na home)</label>
    </div>
    <div class="checkbox-row">
      <input type="checkbox" id="eq-ativo" name="ativo" value="1" <?= $item['ativo'] ? 'checked' : '' ?>>
      <label for="eq-ativo">Ativo (visível no site)</label>
    </div>
  </div>

  <div class="form-actions">
    <a href="<?= url('admin/?section=equipamentos') ?>" class="btn btn-outline-red">Cancelar</a>
    <button type="submit" class="btn btn-primary">Salvar Equipamento</button>
  </div>
</form>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
