<?php
require_once __DIR__ . '/../../config/auth.php';
admin_require_login();

$totalEquip      = (int)$pdo->query('SELECT COUNT(*) FROM equipamentos WHERE ativo = 1')->fetchColumn();
$totalGuindastes = (int)$pdo->query('SELECT COUNT(*) FROM guindastes WHERE ativo = 1')->fetchColumn();
$totalPosts      = (int)$pdo->query('SELECT COUNT(*) FROM blog_posts WHERE publicado = 1')->fetchColumn();
$totalUsuarios   = (int)$pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();

$ultEquip = $pdo->query("
    SELECT e.id, e.nome, e.tipo, e.created_at, c.nome AS cat_nome
      FROM equipamentos e
      LEFT JOIN categorias_equipamentos c ON c.id = e.categoria_id
     ORDER BY e.created_at DESC
     LIMIT 5
")->fetchAll();

$ultPosts = $pdo->query("
    SELECT p.id, p.titulo, p.publicado, p.created_at, c.nome AS cat_nome
      FROM blog_posts p
      LEFT JOIN categorias_blog c ON c.id = p.categoria_id
     ORDER BY p.created_at DESC
     LIMIT 5
")->fetchAll();

$adminTitle = 'Dashboard';
$activeMenu = 'dashboard';
include __DIR__ . '/../includes/admin-header.php';
?>
<h2>Visão Geral</h2>

<div class="metric-grid">
  <div class="metric-card">
    <div class="metric-icon">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="6" width="14" height="11" rx="1"/><path d="M15 9h4l3 4v4h-7"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/></svg>
    </div>
    <div class="num"><?= $totalEquip ?></div>
    <div class="label">Equipamentos Ativos</div>
    <div class="delta">no catálogo</div>
  </div>
  <div class="metric-card">
    <div class="metric-icon yellow">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V5l16 4-16-4M5 9h6M9 21h-4M9 21v-6h4v6"/></svg>
    </div>
    <div class="num"><?= $totalGuindastes ?></div>
    <div class="label">Guindastes Ativos</div>
    <div class="delta">linhas PK + MD</div>
  </div>
  <div class="metric-card">
    <div class="metric-icon blue">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
    </div>
    <div class="num"><?= $totalPosts ?></div>
    <div class="label">Posts Publicados</div>
    <div class="delta">no blog</div>
  </div>
  <div class="metric-card">
    <div class="metric-icon amber">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <div class="num"><?= $totalUsuarios ?></div>
    <div class="label">Usuários do Painel</div>
    <div class="delta">acesso autorizado</div>
  </div>
</div>

<div class="admin-table-wrap">
  <div class="admin-table-head">
    <h3>Últimos Equipamentos cadastrados</h3>
    <a href="<?= url('admin/?section=equipamentos') ?>">Ver todos
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
  </div>
  <table class="admin-table">
    <thead><tr><th></th><th>Nome</th><th>Categoria</th><th>Tipo</th><th>Cadastrado em</th></tr></thead>
    <tbody>
      <?php if ($ultEquip): foreach ($ultEquip as $e): ?>
        <tr>
          <td><div class="thumb-img"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div></td>
          <td style="font-weight:600;"><?= e($e['nome']) ?></td>
          <td><?= e($e['cat_nome']) ?></td>
          <td><?= e(['locacao'=>'Locação','venda'=>'Venda','ambos'=>'Locação e Venda'][$e['tipo']] ?? $e['tipo']) ?></td>
          <td style="color:var(--gray-mid);"><?= e(format_date_br($e['created_at'])) ?></td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="5" class="empty">Nenhum equipamento cadastrado ainda.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="admin-table-wrap">
  <div class="admin-table-head">
    <h3>Últimos Posts</h3>
    <a href="<?= url('admin/?section=blog') ?>">Ver todos
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </a>
  </div>
  <table class="admin-table">
    <thead><tr><th>Título</th><th>Categoria</th><th>Status</th><th>Criado em</th></tr></thead>
    <tbody>
      <?php if ($ultPosts): foreach ($ultPosts as $p): ?>
        <tr>
          <td style="font-weight:600; max-width:420px;"><?= e($p['titulo']) ?></td>
          <td><?= e($p['cat_nome']) ?></td>
          <td><span class="status-badge <?= $p['publicado'] ? 'published' : 'draft' ?>"><?= $p['publicado'] ? 'Publicado' : 'Rascunho' ?></span></td>
          <td style="color:var(--gray-mid);"><?= e(format_date_br($p['created_at'])) ?></td>
        </tr>
      <?php endforeach; else: ?>
        <tr><td colspan="4" class="empty">Nenhum post cadastrado ainda.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
