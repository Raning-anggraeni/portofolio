<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin_page();
$p = get_profile();
$projects = db()->query('SELECT id, title, category, image FROM projects ORDER BY id DESC')->fetchAll();
$csrf = csrf_token();
$fields = [
  ['name', 'Nama lengkap', 'text'], ['tagline', 'Tagline', 'text'],
  ['prodi', 'Program studi', 'text'], ['kampus', 'Kampus', 'text'],
  ['org', 'Organisasi', 'text'], ['org_role', 'Peran di organisasi', 'text'],
  ['job', 'Pekerjaan', 'text'], ['job_desc', 'Deskripsi pekerjaan', 'text'],
  ['phone', 'Nomor WhatsApp', 'text'], ['instagram', 'Username Instagram', 'text'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= e($csrf) ?>">
<title>Admin — Portofolio</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@800&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<header class="admin-head">
  <h1>✿ Admin Portofolio</h1>
  <div>
    <a href="../index.php" target="_blank">Lihat Website →</a>
    <a href="logout.php">Keluar</a>
  </div>
</header>

<main class="admin-main">

  <section class="acard">
    <h2>Edit Profil</h2>
    <form id="profileForm" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save_profile">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

      <div class="frow">
        <?php foreach ($fields as [$key, $label, $type]): ?>
          <div>
            <label for="f_<?= $key ?>"><?= e($label) ?></label>
            <input id="f_<?= $key ?>" name="<?= $key ?>" value="<?= e($p[$key] ?? '') ?>" type="<?= $type ?>">
          </div>
        <?php endforeach; ?>
      </div>

      <label for="f_bio">Bio singkat</label>
      <textarea id="f_bio" name="bio"><?= e($p['bio'] ?? '') ?></textarea>

      <label for="f_skills">Keahlian (pisahkan dengan koma)</label>
      <input id="f_skills" name="skills" value="<?= e($p['skills'] ?? '') ?>">

      <label for="f_photo">Foto profil (JPG/PNG/WEBP, maks 3 MB)</label>
      <input id="f_photo" type="file" name="photo" accept="image/*">
      <?php if (!empty($p['photo'])): ?>
        <img class="preview" src="../<?= e($p['photo']) ?>" alt="Foto profil saat ini">
      <?php endif; ?>

      <button class="btn btn-save" type="submit">Simpan Profil</button>
    </form>
  </section>

  <section class="acard">
    <h2>Upload Proyek Baru</h2>
    <form id="projectForm" enctype="multipart/form-data">
      <input type="hidden" name="action" value="add_project">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

      <label for="p_title">Judul proyek</label>
      <input id="p_title" name="title" required>

      <div class="frow">
        <div>
          <label for="p_category">Kategori</label>
          <select id="p_category" name="category">
            <option>Web Development</option>
            <option>UI/UX Design</option>
            <option>Tugas Kuliah</option>
            <option>Organisasi</option>
            <option>Lainnya</option>
          </select>
        </div>
        <div>
          <label for="p_link">Link proyek (opsional)</label>
          <input id="p_link" name="link" placeholder="https://...">
        </div>
      </div>

      <label for="p_desc">Deskripsi</label>
      <textarea id="p_desc" name="description" required></textarea>

      <label for="p_image">Gambar / screenshot (opsional)</label>
      <input id="p_image" type="file" name="image" accept="image/*">

      <button class="btn btn-save" type="submit">Upload Proyek</button>
    </form>
  </section>

  <section class="acard">
    <h2>Daftar Proyek</h2>
    <div id="projList">
      <?php if (!$projects): ?>
        <p class="hint">Belum ada proyek.</p>
      <?php endif; ?>
      <?php foreach ($projects as $pr): ?>
        <div class="proj-item" data-id="<?= (int)$pr['id'] ?>">
          <div class="th">
            <?php if ($pr['image']): ?><img src="../<?= e($pr['image']) ?>" alt=""><?php else: ?>🌷<?php endif; ?>
          </div>
          <div class="info">
            <strong><?= e($pr['title']) ?></strong>
            <small><?= e($pr['category']) ?></small>
          </div>
          <button class="btn btn-sm btn-danger" data-del="<?= (int)$pr['id'] ?>" type="button">Hapus</button>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

</main>

<div class="toast" id="toast"></div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
