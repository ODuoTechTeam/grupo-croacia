<?php
// includes/card-blog.php — espera $post (array)
if (empty($post) || !is_array($post)) return;
$slug    = $post['slug'] ?? '';
$thumb   = !empty($post['imagem_thumb']) ? upload_url('blog/' . $post['imagem_thumb']) : (!empty($post['imagem_capa']) ? upload_url('blog/' . $post['imagem_capa']) : '');
$catNome = $post['categoria_nome'] ?? '';
$variant = $variant ?? 'card'; // 'card' | 'list'
?>
<?php if ($variant === 'list'): ?>
<a class="blog-list-card" href="<?= e(url('post?slug=' . urlencode($slug))) ?>">
  <div class="blog-cover">
    <?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt="<?= e($post['titulo']) ?>" loading="lazy"><?php endif; ?>
    <?php if ($catNome): ?><span class="cat"><?= e($catNome) ?></span><?php endif; ?>
    <?php if (empty($thumb)): ?><span class="placeholder-tag">// capa</span><?php endif; ?>
  </div>
  <div class="blog-body">
    <div class="date"><?= e(format_date_br($post['created_at'] ?? null)) ?></div>
    <h3><?= e($post['titulo']) ?></h3>
    <?php if (!empty($post['resumo'])): ?>
      <p class="excerpt"><?= e($post['resumo']) ?></p>
    <?php endif; ?>
    <span class="read">Ler mais
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </span>
  </div>
</a>
<?php else: ?>
<a class="blog-card" href="<?= e(url('post?slug=' . urlencode($slug))) ?>">
  <div class="blog-cover">
    <?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt="<?= e($post['titulo']) ?>" loading="lazy"><?php endif; ?>
    <?php if ($catNome): ?><span class="cat"><?= e($catNome) ?></span><?php endif; ?>
    <?php if (empty($thumb)): ?><span class="placeholder-tag">// capa</span><?php endif; ?>
  </div>
  <div class="blog-body">
    <div class="date"><?= e(format_date_br($post['created_at'] ?? null)) ?></div>
    <h3><?= e($post['titulo']) ?></h3>
    <span class="read">Ler mais
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </span>
  </div>
</a>
<?php endif; ?>
