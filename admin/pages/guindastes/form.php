<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$id = (int)($_GET['id'] ?? 0);
$item = [
    'id'=>0,'categoria_id'=>0,'nome'=>'','subtitulo'=>'Guindaste Articulado','slug'=>'','linha'=>'pk',
    'descricao'=>'','caracteristicas'=>'','disponibilidade'=>'',
    'especificacoes'=>'','dados_tecnicos'=>'','tecnologias'=>null,
    'capacidade'=>'','momento_carga'=>'','alcance'=>'','peso'=>'',
    'imagem'=>'','imagem_thumb'=>'','grafico_carga'=>'',
    'destaque'=>0,'ativo'=>1,
];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM guindastes WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) $item = array_merge($item, $row);
}
$cats = $pdo->query('SELECT id, nome FROM categorias_guindastes WHERE ativo = 1 ORDER BY ordem, nome')->fetchAll();

// Decodifica tecnologias para edição em 3 textareas
$tecs = !empty($item['tecnologias']) ? json_decode($item['tecnologias'], true) : [];
$tecHpsc      = $tecs['hpsc']['texto']      ?? '';
$tecPaltronic = $tecs['paltronic']['texto'] ?? '';
$tecRemoto    = $tecs['remoto']['texto']    ?? '';
$tecHpscTit      = $tecs['hpsc']['titulo']      ?? 'HPSC: Monitoramento simultâneo de estabilidade e capacidade de carga';
$tecPaltronicTit = $tecs['paltronic']['titulo'] ?? 'PALTRONIC 50';
$tecRemotoTit    = $tecs['remoto']['titulo']    ?? 'CONTROLE REMOTO';

$adminTitle = $id ? 'Editar Guindaste' : 'Novo Guindaste';
$activeMenu = 'guindastes';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span><?= $id ? 'Editar' : 'Novo' ?> Guindaste</span>
  <span class="actions">
    <a href="<?= url('admin/?section=guindastes') ?>" class="btn btn-outline-red btn-sm">← Voltar</a>
  </span>
</h2>

<form method="post" action="<?= url('admin/actions/guindaste-action.php') ?>" enctype="multipart/form-data" class="admin-form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save">
  <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

  <div class="form-section">
    <h3>Imagem principal</h3>
    <div class="dropzone">
      <?php if (!empty($item['imagem'])): ?>
        <img src="<?= e(upload_url('guindastes/' . $item['imagem'])) ?>" class="preview" alt="">
      <?php endif; ?>
      <div class="arrow">⬆</div>
      <strong>Arraste a imagem aqui</strong>
      <div style="font-size:12px; margin-top:4px;" class="hint">PNG, JPG, WebP até 5MB</div>
      <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp">
    </div>
  </div>

  <div class="form-section">
    <h3>Gráfico de carga (opcional)</h3>
    <div class="dropzone">
      <?php if (!empty($item['grafico_carga'])): ?>
        <img src="<?= e(upload_url('guindastes/' . $item['grafico_carga'])) ?>" class="preview" alt="">
      <?php endif; ?>
      <div class="arrow">⬆</div>
      <strong>Diagrama de cargas</strong>
      <div style="font-size:12px; margin-top:4px;" class="hint">Imagem do gráfico de cargas exibida na aba "Gráfico de Carga"</div>
      <input type="file" name="grafico_carga" accept="image/jpeg,image/png,image/webp">
    </div>
  </div>

  <div class="form-section">
    <h3>Informações Básicas</h3>
    <div class="form-row">
      <div class="form-field">
        <label>Nome</label>
        <input id="gd-nome" name="nome" value="<?= e($item['nome']) ?>" required maxlength="200" placeholder="Ex: Palfinger PK 36002 EH">
      </div>
      <div class="form-field">
        <label>Subtítulo</label>
        <input name="subtitulo" value="<?= e($item['subtitulo']) ?>" maxlength="150" placeholder="Guindaste Articulado">
      </div>
    </div>
    <div class="form-row">
      <div class="form-field">
        <label>Slug (URL)</label>
        <input name="slug" data-slug-source="gd-nome" value="<?= e($item['slug']) ?>" placeholder="palfinger-pk-36002-eh">
      </div>
      <div class="form-field">
        <label>Linha</label>
        <select name="linha" required>
          <option value="pk" <?= $item['linha'] === 'pk' ? 'selected' : '' ?>>PK — Médio/Grande Porte</option>
          <option value="md" <?= $item['linha'] === 'md' ? 'selected' : '' ?>>MD — Compactos</option>
        </select>
      </div>
    </div>
    <div class="form-field">
      <label>Categoria</label>
      <select name="categoria_id" required>
        <option value="">— selecione —</option>
        <?php foreach ($cats as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (int)$item['categoria_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="form-section">
    <h3>Stats em destaque (boxes coloridos)</h3>
    <div class="form-row">
      <div class="form-field">
        <label>Momento de carga</label>
        <input name="momento_carga" value="<?= e($item['momento_carga']) ?>" placeholder="Ex: 13.1 TM" maxlength="50">
      </div>
      <div class="form-field">
        <label>Alcance hidráulico</label>
        <input name="alcance" value="<?= e($item['alcance']) ?>" placeholder="Ex: 14.8 M" maxlength="50">
      </div>
    </div>
    <div class="form-row">
      <div class="form-field">
        <label>Peso do guindaste</label>
        <input name="peso" value="<?= e($item['peso']) ?>" placeholder="Ex: 1.510 KG" maxlength="50">
      </div>
      <div class="form-field">
        <label>Modelo / capacidade textual</label>
        <input name="capacidade" value="<?= e($item['capacidade']) ?>" placeholder="Ex: 13.501 SLD" maxlength="100">
      </div>
    </div>
  </div>

  <div class="form-section">
    <h3>Conteúdo</h3>
    <div class="form-field">
      <label>Descrição curta (subtítulo da seção)</label>
      <textarea name="descricao" rows="2" placeholder="Ex: Extremo alcance e tecnologia embarcada"><?= e($item['descricao']) ?></textarea>
    </div>
    <div class="form-field">
      <label>Características (uma por linha — vira lista de bullets)</label>
      <textarea name="caracteristicas" rows="6" placeholder="Tão desejado momento de carga acima de 12 tm&#10;12% mais capacidade de carga que o PKK 12500&#10;Single Link Plus com inclinação negativa das lanças em 15°&#10;HPSC como opcional"><?= e($item['caracteristicas']) ?></textarea>
    </div>
    <div class="form-field">
      <label>Disponibilidade (uma versão por linha)</label>
      <textarea name="disponibilidade" rows="3" placeholder="SLD 1 - versão básica sem bloqueio contra sobrecarga&#10;SLD 3 - de série com Paltronic 50"><?= e($item['disponibilidade']) ?></textarea>
    </div>
  </div>

  <div class="form-section">
    <h3>Dados Técnicos</h3>
    <div class="form-field">
      <label>Tabela de dados (formato "Chave: valor", uma por linha)</label>
      <textarea name="dados_tecnicos" rows="10" placeholder="Momento máximo de carga: 13,1 tm&#10;Capacidade máxima de carga: 6200 kg&#10;Alcance hidráulico horizontal: 14,8 m&#10;Peso (std): 1510 kg&#10;Abertura das sapatas: 5 m&#10;Pressão de trabalho: 330 bar"><?= e($item['dados_tecnicos']) ?></textarea>
    </div>
  </div>

  <div class="form-section">
    <h3>Tecnologias (3 abas exibidas no detalhe)</h3>
    <div class="form-row">
      <div class="form-field">
        <label>Sistema HPSC — título</label>
        <input name="tec_hpsc_titulo" value="<?= e($tecHpscTit) ?>">
      </div>
    </div>
    <div class="form-field">
      <label>Sistema HPSC — texto (separe parágrafos com 2 quebras de linha)</label>
      <textarea name="tec_hpsc" rows="5"><?= e($tecHpsc) ?></textarea>
    </div>

    <div class="form-row" style="margin-top:18px;">
      <div class="form-field">
        <label>Paltronic 50 — título</label>
        <input name="tec_paltronic_titulo" value="<?= e($tecPaltronicTit) ?>">
      </div>
    </div>
    <div class="form-field">
      <label>Paltronic 50 — texto</label>
      <textarea name="tec_paltronic" rows="5"><?= e($tecPaltronic) ?></textarea>
    </div>

    <div class="form-row" style="margin-top:18px;">
      <div class="form-field">
        <label>Controle Remoto — título</label>
        <input name="tec_remoto_titulo" value="<?= e($tecRemotoTit) ?>">
      </div>
    </div>
    <div class="form-field">
      <label>Controle Remoto — texto</label>
      <textarea name="tec_remoto" rows="5"><?= e($tecRemoto) ?></textarea>
    </div>
  </div>

  <div class="form-section">
    <h3>Especificações extras (legado — opcional)</h3>
    <div class="form-field">
      <label>Especificações livres (uma por linha)</label>
      <textarea name="especificacoes" rows="4" placeholder="Sistema HPSC&#10;Comando rádio remoto"><?= e($item['especificacoes']) ?></textarea>
    </div>
  </div>

  <div class="form-section">
    <h3>Visibilidade</h3>
    <div class="checkbox-row"><input type="checkbox" id="gd-destaque" name="destaque" value="1" <?= $item['destaque'] ? 'checked' : '' ?>><label for="gd-destaque">Destaque na listagem</label></div>
    <div class="checkbox-row"><input type="checkbox" id="gd-ativo"   name="ativo"   value="1" <?= $item['ativo']    ? 'checked' : '' ?>><label for="gd-ativo">Ativo (visível no site)</label></div>
  </div>

  <div class="form-actions">
    <a href="<?= url('admin/?section=guindastes') ?>" class="btn btn-outline-red">Cancelar</a>
    <button type="submit" class="btn btn-primary">Salvar Guindaste</button>
  </div>
</form>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
