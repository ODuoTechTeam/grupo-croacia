// Grupo Croácia — Admin scripts
(function () {
  'use strict';

  // Sidebar toggle (mobile)
  var toggle = document.getElementById('admin-side-toggle');
  var side   = document.getElementById('admin-side');
  if (toggle && side) {
    toggle.addEventListener('click', function () { side.classList.toggle('open'); });
    document.addEventListener('click', function (e) {
      if (window.innerWidth <= 800 && side.classList.contains('open') && !side.contains(e.target) && e.target !== toggle && !toggle.contains(e.target)) {
        side.classList.remove('open');
      }
    });
  }

  // Auto-flash dismissal
  var flash = document.getElementById('flash-toast');
  if (flash) setTimeout(function () { flash.style.opacity = '0'; flash.style.transform = 'translateY(20px)'; }, 3500);

  // Slug auto-gen baseado no nome
  function slugify(s) {
    return (s || '').toString().toLowerCase()
      .normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }
  document.querySelectorAll('[data-slug-source]').forEach(function (slugInput) {
    var sourceId = slugInput.getAttribute('data-slug-source');
    var src = document.getElementById(sourceId);
    if (!src) return;
    var manual = slugInput.value.trim() !== '';
    slugInput.addEventListener('input', function () { manual = slugInput.value.trim() !== ''; });
    src.addEventListener('input', function () { if (!manual) slugInput.value = slugify(src.value); });
  });

  // Image preview no dropzone
  document.querySelectorAll('.dropzone').forEach(function (zone) {
    var input = zone.querySelector('input[type=file]');
    if (!input) return;
    var preview = zone.querySelector('.preview');
    var hint    = zone.querySelector('.hint');
    function updatePreview(file) {
      if (!file) return;
      if (!file.type.match(/^image\//)) return;
      var rd = new FileReader();
      rd.onload = function (ev) {
        if (!preview) {
          preview = document.createElement('img');
          preview.className = 'preview';
          zone.insertBefore(preview, zone.firstChild);
        }
        preview.src = ev.target.result;
        if (hint) hint.textContent = file.name;
      };
      rd.readAsDataURL(file);
    }
    input.addEventListener('change', function () { updatePreview(input.files && input.files[0]); });
    ['dragover','dragenter'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('drag'); }); });
    ['dragleave','drop'].forEach(function (ev) { zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.remove('drag'); }); });
    zone.addEventListener('drop', function (e) {
      var f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
      if (f) { input.files = e.dataTransfer.files; updatePreview(f); }
    });
  });

  // Confirmação de exclusão
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = form.getAttribute('data-confirm') || 'Tem certeza?';
      if (!confirm(msg)) e.preventDefault();
    });
  });
})();
