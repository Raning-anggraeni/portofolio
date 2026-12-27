(function () {
  'use strict';

  var API = 'api.php';

  function toast(msg) {
    var t = document.getElementById('toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(t._h);
    t._h = setTimeout(function () { t.classList.remove('show'); }, 2600);
  }

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  function send(formData) {
    return fetch(API, { method: 'POST', body: formData, credentials: 'same-origin' })
      .then(function (res) {
        return res.json().catch(function () { return { ok: false, message: 'Respons server tidak valid.' }; })
          .then(function (data) { data.ok = res.ok && data.ok; return data; });
      })
      .catch(function () { return { ok: false, message: 'Koneksi ke server gagal.' }; });
  }

  function setBusy(form, busy) {
    var btn = form.querySelector('button[type="submit"]');
    if (btn) { btn.disabled = busy; btn.dataset.label = btn.dataset.label || btn.textContent; btn.textContent = busy ? 'Menyimpan…' : btn.dataset.label; }
  }

  // Simpan profil
  var profileForm = document.getElementById('profileForm');
  if (profileForm) {
    profileForm.addEventListener('submit', function (e) {
      e.preventDefault();
      setBusy(profileForm, true);
      send(new FormData(profileForm)).then(function (res) {
        setBusy(profileForm, false);
        toast(res.message || (res.ok ? 'Tersimpan' : 'Gagal menyimpan'));
        if (res.ok) setTimeout(function () { location.reload(); }, 900);
      });
    });
  }

  // Tambah proyek
  var projectForm = document.getElementById('projectForm');
  if (projectForm) {
    projectForm.addEventListener('submit', function (e) {
      e.preventDefault();
      setBusy(projectForm, true);
      send(new FormData(projectForm)).then(function (res) {
        setBusy(projectForm, false);
        toast(res.message || (res.ok ? 'Berhasil' : 'Gagal'));
        if (res.ok) setTimeout(function () { location.reload(); }, 900);
      });
    });
  }

  // Hapus proyek (event delegation)
  var list = document.getElementById('projList');
  if (list) {
    list.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-del]');
      if (!btn) return;
      if (!confirm('Hapus proyek ini?')) return;
      var fd = new FormData();
      fd.append('action', 'delete_project');
      fd.append('id', btn.dataset.del);
      fd.append('csrf', document.querySelector('meta[name="csrf-token"]').content);
      send(fd).then(function (res) {
        toast(res.message || (res.ok ? 'Dihapus' : 'Gagal'));
        if (res.ok) {
          var item = btn.closest('.proj-item');
          if (item) item.remove();
        }
      });
    });
  }
})();
