<?php
// includes/pagination.php — espera $currentPage, $totalPages, $baseUrl (já com query separator final)
$currentPage = max(1, (int)($currentPage ?? 1));
$totalPages  = max(1, (int)($totalPages ?? 1));
$baseUrl     = $baseUrl ?? '?page=';
if ($totalPages <= 1) return;

$buildUrl = function (int $p) use ($baseUrl) {
    $sep = (strpos($baseUrl, '?') === false) ? '?' : '&';
    return $baseUrl . (str_ends_with($baseUrl, '?') || str_ends_with($baseUrl, '&') ? '' : $sep) . 'p=' . $p;
};
?>
<nav class="pagination" aria-label="Paginação">
  <?php if ($currentPage > 1): ?>
    <a href="<?= e($buildUrl($currentPage - 1)) ?>">← Anterior</a>
  <?php else: ?>
    <span class="disabled">← Anterior</span>
  <?php endif; ?>

  <?php
  $start = max(1, $currentPage - 2);
  $end   = min($totalPages, $currentPage + 2);
  if ($start > 1) {
      echo '<a href="' . e($buildUrl(1)) . '">1</a>';
      if ($start > 2) echo '<span class="disabled">…</span>';
  }
  for ($i = $start; $i <= $end; $i++) {
      if ($i === $currentPage) echo '<span class="active">' . $i . '</span>';
      else echo '<a href="' . e($buildUrl($i)) . '">' . $i . '</a>';
  }
  if ($end < $totalPages) {
      if ($end < $totalPages - 1) echo '<span class="disabled">…</span>';
      echo '<a href="' . e($buildUrl($totalPages)) . '">' . $totalPages . '</a>';
  }
  ?>

  <?php if ($currentPage < $totalPages): ?>
    <a href="<?= e($buildUrl($currentPage + 1)) ?>">Próximo →</a>
  <?php else: ?>
    <span class="disabled">Próximo →</span>
  <?php endif; ?>
</nav>
