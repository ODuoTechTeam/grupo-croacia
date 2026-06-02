    </div>
  </div>
</div>

<?php if (!empty($_SESSION['flash'])): ?>
<div class="toast" id="flash-toast"><span style="color:#10b981;">✓</span> <?= e($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
<div class="toast" id="flash-toast" style="border-left-color:#dc2626;"><span style="color:#dc2626;">✕</span> <?= e($_SESSION['flash_error']) ?></div>
<?php unset($_SESSION['flash_error']); endif; ?>

<script src="<?= asset('js/admin.js') ?>" defer></script>
</body>
</html>
