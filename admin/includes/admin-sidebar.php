<?php
$activeMenu = $activeMenu ?? '';
$menu = [
    ['key' => 'dashboard',    'label' => 'Dashboard',    'url' => url('admin/'),                                'icon' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>'],
    ['key' => 'equipamentos', 'label' => 'Equipamentos', 'url' => url('admin/?section=equipamentos'),           'icon' => '<rect x="1" y="6" width="14" height="11" rx="1"/><path d="M15 9h4l3 4v4h-7"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>'],
    ['key' => 'guindastes',   'label' => 'Guindastes',   'url' => url('admin/?section=guindastes'),             'icon' => '<path d="M5 21V5l16 4M5 9h6M9 21v-6h4v6"/>'],
    ['key' => 'blog',         'label' => 'Blog',         'url' => url('admin/?section=blog'),                   'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/>'],
    ['key' => 'categorias',   'label' => 'Categorias',   'url' => url('admin/?section=categorias'),             'icon' => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>'],
    ['key' => 'usuarios',     'label' => 'Usuários',     'url' => url('admin/?section=usuarios'),               'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
    ['key' => 'configuracoes','label' => 'Configurações','url' => url('admin/?section=configuracoes'),          'icon' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3h0a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8v0a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>'],
];
?>
<aside class="admin-side" id="admin-side">
  <a href="<?= url('admin/') ?>" class="logo" style="color: white; flex-direction: column; gap: 8px; align-items: flex-start;" aria-label="Admin Grupo Croácia">
    <img src="<?= asset('img/logo-croacia.png') ?>" alt="Grupo Croácia" class="logo-img">
    <small style="font-family: var(--font-heading); font-weight: 700; font-size: 10px; letter-spacing: 4px; color: rgba(255,255,255,.5); text-transform: uppercase;">Admin Panel</small>
  </a>
  <nav class="admin-menu">
    <?php foreach ($menu as $m): ?>
      <a href="<?= e($m['url']) ?>" class="<?= $activeMenu === $m['key'] ? 'active' : '' ?>">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $m['icon'] ?></svg>
        <?= e($m['label']) ?>
      </a>
    <?php endforeach; ?>
    <div class="divider"></div>
    <a href="<?= url('') ?>" target="_blank">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
      Ver Site
    </a>
    <a href="<?= url('admin/logout.php') ?>">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
      Sair
    </a>
  </nav>
</aside>
