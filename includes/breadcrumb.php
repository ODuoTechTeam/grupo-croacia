<?php
// includes/breadcrumb.php — espera $breadcrumbs = [['label'=>'Home','url'=>'/'], ['label'=>'Equipamentos']]
$breadcrumbs = $breadcrumbs ?? [];
if (empty($breadcrumbs)) return;
?>
<div class="breadcrumb">
  <?php foreach ($breadcrumbs as $i => $bc):
    $isLast = ($i === count($breadcrumbs) - 1); ?>
    <?php if (!empty($bc['url']) && !$isLast): ?>
      <a href="<?= e($bc['url']) ?>"><?= e($bc['label']) ?></a>
    <?php else: ?>
      <span class="current"><?= e($bc['label']) ?></span>
    <?php endif; ?>
    <?php if (!$isLast): ?><span class="sep">/</span><?php endif; ?>
  <?php endforeach; ?>
</div>
