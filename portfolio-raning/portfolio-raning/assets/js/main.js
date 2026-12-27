(function () {
  'use strict';

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  // Menu mobile
  var menuBtn = document.getElementById('menuBtn');
  var navLinks = document.getElementById('navLinks');
  if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', function () { navLinks.classList.toggle('open'); });
    navLinks.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { navLinks.classList.remove('open'); });
    });
  }

  // Efek 3D tilt
  function tilt(el, clientX, clientY, max) {
    var r = el.getBoundingClientRect();
    var px = (clientX - r.left) / r.width - 0.5;
    var py = (clientY - r.top) / r.height - 0.5;
    el.style.transform = 'perspective(900px) rotateX(' + (-py * max) + 'deg) rotateY(' + (px * max) + 'deg)';
  }
  function bindTilt(el, max) {
    el.addEventListener('mousemove', function (e) { tilt(el, e.clientX, e.clientY, max); });
    el.addEventListener('mouseleave', function () { el.style.transform = ''; });
  }

  var card3d = document.getElementById('card3d');
  var scene = document.getElementById('scene');
  if (card3d && scene) {
    scene.addEventListener('mousemove', function (e) {
      var r = card3d.getBoundingClientRect();
      var px = (e.clientX - r.left) / r.width - 0.5;
      var py = (e.clientY - r.top) / r.height - 0.5;
      card3d.style.transform = 'rotateX(' + (-py * 25) + 'deg) rotateY(' + (px * 25) + 'deg)';
    });
    scene.addEventListener('mouseleave', function () { card3d.style.transform = ''; });
  }
  document.querySelectorAll('[data-tilt]').forEach(function (el) { bindTilt(el, 6); });

  // Muat proyek dari API
  var grid = document.getElementById('projectGrid');
  if (!grid) return;

  fetch('api/projects.php', { headers: { 'Accept': 'application/json' } })
    .then(function (res) {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      return res.json();
    })
    .then(function (data) {
      var list = data.projects || [];
      if (!list.length) {
        grid.innerHTML = '<p class="empty">Proyek akan segera ditampilkan di sini ✨</p>';
        return;
      }
      grid.innerHTML = list.map(function (p) {
        var thumb = p.image
          ? '<img src="' + esc(p.image) + '" alt="' + esc(p.title) + '" loading="lazy">'
          : '🌷';
        var link = p.link
          ? '<a class="link" href="' + esc(p.link) + '" target="_blank" rel="noopener">Lihat Proyek →</a>'
          : '';
        return '<article class="project" data-tilt>' +
                 '<div class="thumb">' + thumb + '</div>' +
                 '<div class="body">' +
                   '<span class="cat">' + esc(p.category || 'Proyek') + '</span>' +
                   '<h3>' + esc(p.title) + '</h3>' +
                   '<p>' + esc(p.description) + '</p>' +
                   link +
                 '</div>' +
               '</article>';
      }).join('');
      grid.querySelectorAll('[data-tilt]').forEach(function (el) { bindTilt(el, 8); });
    })
    .catch(function () {
      grid.innerHTML = '<p class="empty">Gagal memuat proyek. Coba muat ulang halaman.</p>';
    });
})();
