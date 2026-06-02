<?php
// pages/blog-post.php — ?slug=
$slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($_GET['slug'] ?? ''));
if (!$slug) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug, u.nome AS autor_nome
      FROM blog_posts p
      LEFT JOIN categorias_blog c ON c.id = p.categoria_id
      LEFT JOIN usuarios u ON u.id = p.usuario_id
     WHERE p.slug = :slug AND p.publicado = 1
     LIMIT 1
");
$stmt->execute([':slug' => $slug]);
$post = $stmt->fetch();
if (!$post) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle       = $post['titulo'] . ' — Blog ' . SITE_NAME;
$pageDescription = $post['resumo'] ?: mb_strimwidth(strip_tags($post['conteudo']), 0, 160, '…');
$activeNav       = 'blog';
$pageOgImage     = !empty($post['imagem_capa']) ? upload_url('blog/' . $post['imagem_capa']) : asset('img/logo-croacia.png');

// Relacionados
$rel = $pdo->prepare("
    SELECT p.*, c.nome AS categoria_nome
      FROM blog_posts p
      LEFT JOIN categorias_blog c ON c.id = p.categoria_id
     WHERE p.publicado = 1 AND p.id <> :id
     ORDER BY (p.categoria_id = :cat) DESC, p.created_at DESC
     LIMIT 3
");
$rel->execute([':id' => $post['id'], ':cat' => $post['categoria_id']]);
$relacionados = $rel->fetchAll();

$breadcrumbs = [
    ['label' => 'Home', 'url' => url('')],
    ['label' => 'Blog', 'url' => url('blog')],
    ['label' => $post['categoria_nome'] ?? '', 'url' => url('blog?cat=' . urlencode($post['categoria_slug'] ?? ''))],
    ['label' => mb_strimwidth($post['titulo'], 0, 50, '…')],
];

$shareUrl = BASE_URL . '/blog/' . urlencode($post['slug']);
$readingTime = max(2, (int)round(str_word_count(strip_tags($post['conteudo'])) / 200));
$capa = !empty($post['imagem_capa']) ? upload_url('blog/' . $post['imagem_capa']) : '';

include __DIR__ . '/../includes/header.php';
?>

<section class="inner-hero inner-hero--mini">
  <div class="container">
    <?php include __DIR__ . '/../includes/breadcrumb.php'; ?>
  </div>
</section>

<article class="post-article">
  <div class="post-cover">
    <?php if ($capa): ?>
      <img src="<?= e($capa) ?>" alt="<?= e($post['titulo']) ?>">
    <?php else: ?>
      <span class="placeholder-tag">// capa do post</span>
    <?php endif; ?>
  </div>
  <div class="post-meta">
    <?php if (!empty($post['categoria_nome'])): ?><span class="cat"><?= e($post['categoria_nome']) ?></span><?php endif; ?>
    <span><?= e(format_date_br($post['created_at'])) ?></span>
    <?php if (!empty($post['autor_nome'])): ?><span>·</span><span>Por <?= e($post['autor_nome']) ?></span><?php endif; ?>
    <span style="margin-left:auto;">~ <?= $readingTime ?> min leitura</span>
  </div>
  <h1><?= e($post['titulo']) ?></h1>
  <div class="post-content">
    <?= $post['conteudo'] /* HTML do TinyMCE — confiável, vem do admin */ ?>
  </div>
  <div class="post-share">
    <span>Compartilhe</span>
    <a href="https://wa.me/?text=<?= urlencode($post['titulo'] . ' ' . $shareUrl) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.6 14.2c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.7.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5-.1-.1-.7-1.6-.9-2.2-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1 2.9 1.2 3.1c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.7-.7 1.9-1.3.2-.7.2-1.2.2-1.3-.1-.1-.3-.2-.6-.3zM12 2C6.5 2 2 6.5 2 12c0 1.8.5 3.5 1.3 5L2 22l5.2-1.4c1.4.8 3.1 1.2 4.8 1.2 5.5 0 10-4.5 10-10S17.5 2 12 2z"/></svg>
    </a>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="Facebook">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.5 9.9v-7H8v-2.9h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.5 2.9h-2.3v7A10 10 0 0 0 22 12z"/></svg>
    </a>
    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14zM8 17v-7H6v7h2zM7 8.7A1.2 1.2 0 1 0 7 6.3 1.2 1.2 0 0 0 7 8.7zm11 8.3v-3.8c0-2-1.1-3-2.6-3-1.2 0-1.7.7-2 1.1V10h-2v7h2v-3.9c0-1 .7-1.5 1.4-1.5.7 0 1.2.4 1.2 1.5V17h2z"/></svg>
    </a>
  </div>
</article>

<?php if ($relacionados): ?>
<section class="section section--gray">
  <div class="container">
    <div class="section-head" style="text-align:left;">
      <div class="eyebrow">Continue lendo</div>
      <h2 class="section-title">Posts relacionados</h2>
    </div>
    <div class="blog-grid">
      <?php foreach ($relacionados as $post) include __DIR__ . '/../includes/card-blog.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
