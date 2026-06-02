// Grupo Croácia — Script público
(function () {
  'use strict';

  // Header scroll effect
  var header = document.getElementById('site-header');
  if (header) {
    var onScroll = function () {
      if (window.scrollY > 24) header.classList.add('scrolled');
      else header.classList.remove('scrolled');
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Mobile menu
  var toggle    = document.getElementById('menu-toggle');
  var mobileEl  = document.getElementById('mobile-menu');
  var closeBtn  = document.getElementById('mobile-close');
  if (toggle && mobileEl) {
    toggle.addEventListener('click', function () { mobileEl.classList.add('open'); document.body.style.overflow = 'hidden'; });
    if (closeBtn) closeBtn.addEventListener('click', function () { mobileEl.classList.remove('open'); document.body.style.overflow = ''; });
    mobileEl.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { mobileEl.classList.remove('open'); document.body.style.overflow = ''; });
    });
  }

  // Tabs (guindaste detalhe)
  document.querySelectorAll('[data-tabs]').forEach(function (tabs) {
    var btns   = tabs.querySelectorAll('.gd-tab');
    var panels = tabs.querySelectorAll('.gd-tab-panel');
    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        var id = b.getAttribute('data-tab');
        btns.forEach(function (x) { x.classList.toggle('active', x === b); });
        panels.forEach(function (p) { p.classList.toggle('active', p.id === id); });
      });
    });
  });

  // Smooth scroll para âncoras internas
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('href').slice(1);
      if (!id) return;
      var target = document.getElementById(id);
      if (target) {
        e.preventDefault();
        var headerOffset = 100;
        var top = target.getBoundingClientRect().top + window.scrollY - headerOffset;
        window.scrollTo({ top: top, behavior: 'smooth' });
      }
    });
  });

})();
