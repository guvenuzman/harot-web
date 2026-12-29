/* Harot Kozmetik: menü, belge büyütme, video, scroll reveal. */
(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var header = document.getElementById('site-header');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-stuck', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  var btn = document.querySelector('.menu-btn'), nav = document.getElementById('main-nav');
  function setMenu(open) {
    if (!btn || !nav) return;
    nav.classList.toggle('open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  if (btn && nav) {
    btn.addEventListener('click', function () { setMenu(!nav.classList.contains('open')); });
    nav.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });
  }

  var box = document.getElementById('lightbox');
  if (box && box.showModal) {
    var img = box.querySelector('img');
    document.addEventListener('click', function (e) {
      var a = e.target.closest('[data-lightbox]');
      if (!a) return;
      e.preventDefault();
      img.src = a.getAttribute('href');
      img.alt = (a.querySelector('img') || {}).alt || '';
      box.showModal();
    });
    box.addEventListener('click', function (e) { if (e.target === box || e.target.closest('.close')) box.close(); });
  }

  document.querySelectorAll('[data-video-toggle]').forEach(function (b) {
    var v = document.getElementById(b.getAttribute('data-video-toggle'));
    if (!v) return;
    function label() { b.textContent = v.paused ? b.dataset.play : b.dataset.pause; }
    var save = navigator.connection && navigator.connection.saveData;
    if (v.hasAttribute('data-autoplay') && !reduce && !save && window.matchMedia('(min-width: 961px)').matches) {
      v.preload = 'auto'; var p = v.play(); if (p && p.catch) p.catch(function () {});
    }
    v.addEventListener('play', label); v.addEventListener('pause', label); label();
    b.addEventListener('click', function () { v.paused ? v.play() : v.pause(); });
  });

  var reveals = document.querySelectorAll('.reveal');
  if (reveals.length) {
    if (reduce || !('IntersectionObserver' in window)) {
      reveals.forEach(function (el) { el.classList.add('is-in'); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-in');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
      reveals.forEach(function (el) { io.observe(el); });
      setTimeout(function () { reveals.forEach(function (el) { el.classList.add('is-in'); }); }, 1600);
    }
  }

  document.querySelectorAll('.prose table').forEach(function (table) {
    if (table.parentElement && table.parentElement.classList.contains('table-wrap')) return;
    var wrap = document.createElement('div');
    wrap.className = 'table-wrap';
    table.parentNode.insertBefore(wrap, table);
    wrap.appendChild(table);
  });

  var f = document.querySelector('[data-focus]');
  if (f) f.focus();
})();
