<?php
require_once __DIR__ . '/../../../config/auth.php';
admin_require_login();

$id = (int)($_GET['id'] ?? 0);
$item = ['id'=>0,'categoria_id'=>0,'titulo'=>'','slug'=>'','resumo'=>'','conteudo'=>'','imagem_capa'=>'','imagem_thumb'=>'','tags'=>'','publicado'=>0];
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM blog_posts WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) $item = $row;
}
$cats = $pdo->query('SELECT id, nome FROM categorias_blog WHERE ativo = 1 ORDER BY nome')->fetchAll();

$adminTitle = $id ? 'Editar Post' : 'Novo Post';
$activeMenu = 'blog';
include __DIR__ . '/../../includes/admin-header.php';
?>
<h2 class="with-action">
  <span><?= $id ? 'Editar' : 'Novo' ?> Post</span>
  <span class="actions">
    <a href="<?= url('admin/?section=blog') ?>" class="btn btn-outline-red btn-sm">← Voltar</a>
  </span>
</h2>

<form method="post" action="<?= url('admin/actions/blog-action.php') ?>" enctype="multipart/form-data" class="admin-form-card">
  <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="action" value="save">
  <?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>

  <div class="form-section">
    <h3>Imagem de capa</h3>
    <div class="dropzone">
      <?php if (!empty($item['imagem_capa'])): ?>
        <img src="<?= e(upload_url('blog/' . $item['imagem_capa'])) ?>" class="preview" alt="">
      <?php endif; ?>
      <div class="arrow">⬆</div>
      <strong>Arraste a capa aqui</strong>
      <div style="font-size:12px; margin-top:4px;" class="hint">Recomendado 1200×630px · PNG, JPG, WebP até 5MB</div>
      <input type="file" name="imagem_capa" accept="image/jpeg,image/png,image/webp">
    </div>
  </div>

  <div class="form-section">
    <h3>Informações Básicas</h3>
    <div class="form-field">
      <label>Título</label>
      <input id="post-titulo" name="titulo" value="<?= e($item['titulo']) ?>" required maxlength="250">
    </div>
    <div class="form-row">
      <div class="form-field">
        <label>Slug (URL)</label>
        <input name="slug" data-slug-source="post-titulo" value="<?= e($item['slug']) ?>" maxlength="250">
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
    <div class="form-field">
      <label>Resumo</label>
      <textarea name="resumo" rows="3" maxlength="500" placeholder="Texto curto que aparece na listagem (até 500 caracteres)"><?= e($item['resumo']) ?></textarea>
    </div>
    <div class="form-field">
      <label>Tags</label>
      <input name="tags" value="<?= e($item['tags']) ?>" placeholder="palfinger, guindastes, manutenção">
    </div>
  </div>

  <div class="form-section">
    <h3>Conteúdo</h3>
    <div class="form-field">
      <div id="editor"></div>
      <textarea id="conteudo" name="conteudo" hidden><?= e($item['conteudo']) ?></textarea>
      <p style="font-size:12px; color:var(--gray-mid); margin-top:8px;">Use a barra acima para formatar — títulos, negrito, listas, citações, links e imagens. Para incluir imagem, clique no ícone de imagem e cole a URL pública (ou faça upload em <strong>Imagem de capa</strong> e use a URL gerada).</p>
    </div>
  </div>

  <div class="form-section">
    <h3>Publicação</h3>
    <div class="checkbox-row">
      <input type="checkbox" id="post-pub" name="publicado" value="1" <?= $item['publicado'] ? 'checked' : '' ?>>
      <label for="post-pub">Publicar (visível no blog)</label>
    </div>
  </div>

  <div class="form-actions">
    <a href="<?= url('admin/?section=blog') ?>" class="btn btn-outline-red">Cancelar</a>
    <button type="submit" class="btn btn-primary">Salvar Post</button>
  </div>
</form>

<!-- Editor Quill (gratuito, sem API key) -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
  #editor { background: white; min-height: 420px; font-family: 'Open Sans', sans-serif; font-size: 15px; line-height: 1.7; }
  #editor .ql-editor { min-height: 420px; padding: 18px 20px; }
  .ql-toolbar.ql-snow { background: var(--gray-100); border-color: var(--gray-border); border-radius: 6px 6px 0 0; }
  .ql-container.ql-snow { border-color: var(--gray-border); border-radius: 0 0 6px 6px; }
  .ql-editor h2 { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 22px; margin: 16px 0 8px; }
  .ql-editor h3 { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 18px; margin: 14px 0 6px; }
  .ql-editor blockquote { border-left: 4px solid var(--red); padding: 4px 16px; color: var(--blue-dark); background: var(--gray-100); }
</style>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
  (function () {
    var hidden = document.getElementById('conteudo');
    var quill = new Quill('#editor', {
      theme: 'snow',
      placeholder: 'Escreva o conteúdo do post…',
      modules: {
        toolbar: [
          [{ header: [2, 3, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['blockquote', 'code-block'],
          [{ align: [] }],
          ['link', 'image'],
          ['clean'],
        ],
      },
    });
    // Carrega conteúdo existente
    if (hidden.value) {
      quill.clipboard.dangerouslyPasteHTML(0, hidden.value);
    }
    // Sincroniza com hidden textarea no submit
    var form = hidden.closest('form');
    form.addEventListener('submit', function () {
      hidden.value = quill.root.innerHTML;
    });
  })();
</script>

<?php include __DIR__ . '/../../includes/admin-footer.php'; ?>
