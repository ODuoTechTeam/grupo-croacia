<?php
// includes/card-guindaste.php — espera $guindaste (array)
if (empty($guindaste) || !is_array($guindaste)) return;
$slug   = $guindaste['slug'] ?? '';
$thumb  = !empty($guindaste['imagem_thumb']) ? upload_url('guindastes/' . $guindaste['imagem_thumb']) : (!empty($guindaste['imagem']) ? upload_url('guindastes/' . $guindaste['imagem']) : '');
$linha  = strtoupper($guindaste['linha'] ?? '');
?>
<a class="linha-card" href="<?= e(url('guindaste?slug=' . urlencode($slug))) ?>" style="text-decoration:none;">
  <div class="linha-cover">
    <?php if ($thumb): ?>
      <img src="<?= e($thumb) ?>" alt="<?= e($guindaste['nome']) ?>" loading="lazy">
    <?php endif; ?>
    <span class="garantia">★ 3 ANOS DE GARANTIA</span>
    <?php if (empty($thumb)): ?>
      <span class="ph-tag">// guindaste · <?= e(strtolower($guindaste['nome'])) ?></span>
    <?php endif; ?>
  </div>
  <div class="linha-body">
    <h3><?= e($guindaste['nome']) ?> <span class="palfinger-wordmark">PALFINGER</span></h3>
    <?php if (!empty($guindaste['capacidade'])): ?>
      <p><strong>Momento de carga:</strong> <?= e($guindaste['capacidade']) ?> · Linha <?= e($linha) ?></p>
    <?php endif; ?>
    <p><?= e(mb_strimwidth(strip_tags($guindaste['descricao'] ?? ''), 0, 220, '…')) ?></p>
    <?php
      $points = [];
      if (!empty($guindaste['especificacoes'])) {
          $points = array_slice(array_filter(array_map('trim', explode("\n", $guindaste['especificacoes']))), 0, 4);
      }
    ?>
    <?php if ($points): ?>
      <ul>
        <?php foreach ($points as $p): ?><li><?= e($p) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <span class="btn btn-primary" style="margin-top:24px;">Ver detalhes
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </span>
  </div>
</a>
