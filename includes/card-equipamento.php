<?php
// includes/card-equipamento.php — espera $equip (array)
if (empty($equip) || !is_array($equip)) return;
$tipoLabel = ['locacao' => 'Locação', 'venda' => 'Venda', 'ambos' => 'Locação e Venda'][$equip['tipo'] ?? 'locacao'] ?? 'Locação';
$tipoClass = ['locacao' => 'type-locacao', 'venda' => 'type-venda', 'ambos' => 'type-ambos'][$equip['tipo'] ?? 'locacao'] ?? '';
$slug      = $equip['slug'] ?? '';
$thumb     = !empty($equip['imagem_thumb']) ? upload_url('equipamentos/' . $equip['imagem_thumb']) : (!empty($equip['imagem']) ? upload_url('equipamentos/' . $equip['imagem']) : '');
$catNome   = $equip['categoria_nome'] ?? '';
$specs     = $equip['especificacoes'] ?? '';
$primeiraSpec = $specs ? trim(strtok($specs, "\n")) : '';
?>
<a class="equip-card" href="<?= e(url('equipamento?slug=' . urlencode($slug))) ?>">
  <div class="equip-img">
    <?php if ($thumb): ?>
      <img src="<?= e($thumb) ?>" alt="<?= e($equip['nome']) ?>" loading="lazy">
    <?php else: ?>
      <div class="placeholder-mark">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.27 6.96L12 12l8.73-5.04M12 22V12"/></svg>
      </div>
      <span>// produto · <?= e(mb_strtolower($catNome)) ?></span>
    <?php endif; ?>
  </div>
  <div class="equip-body">
    <div style="display:flex; gap:6px; flex-wrap:wrap;">
      <?php if ($catNome): ?><span class="equip-cat"><?= e($catNome) ?></span><?php endif; ?>
      <span class="equip-cat <?= e($tipoClass) ?>"><?= e($tipoLabel) ?></span>
    </div>
    <div class="equip-name"><?= e($equip['nome']) ?></div>
    <div class="equip-meta">
      <?php if ($primeiraSpec): ?>
        <span><b>Spec</b> · <?= e(mb_strimwidth($primeiraSpec, 0, 35, '…')) ?></span>
      <?php else: ?>
        <span><b>Disponível</b></span>
      <?php endif; ?>
      <span style="color:#10b981; font-weight:600;">● Disponível</span>
    </div>
  </div>
</a>
