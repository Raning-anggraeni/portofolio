<?php
require_once __DIR__ . '/includes/bootstrap.php';
$p = get_profile();
$nameParts = explode(' ', trim($p['name'] ?? 'Portofolio'), 2);
$firstName = $nameParts[0];
$lastName = $nameParts[1] ?? '';
$photoUrl = !empty($p['photo']) ? $p['photo'] : '';
$skills = array_filter(array_map('trim', explode(',', $p['skills'] ?? '')));
$waLink = whatsapp_link($p['phone'] ?? '');
$igUser = ltrim($p['instagram'] ?? '', '@');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($p['name']) ?> — Portofolio1</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="bg-shapes" aria-hidden="true">
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>
</div>

<nav>
  <div class="logo"><?= e($firstName) ?>.</div>
  <button class="menu-btn" id="menuBtn" aria-label="Menu">☰</button>
  <ul class="nav-links" id="navLinks">
    <li><a href="#home">Beranda</a></li>
    <li><a href="#about">Tentang</a></li>
    <li><a href="#organisasi">Organisasi</a></li>
    <li><a href="#projects">Proyek</a></li>
    <li><a href="#contact">Kontak</a></li>
  </ul>
</nav>

<section class="hero" id="home">
  <div>
    <span class="hero-tag"><?= e($p['tagline']) ?></span>
    <h1><?= e($firstName) ?> <em><?= e($lastName) ?></em></h1>
    <p class="lead"><?= e($p['bio']) ?></p>
    <a class="btn" href="#projects">Lihat Proyek</a>
    <a class="btn ghost" href="#contact">Hubungi Saya</a>
  </div>
  <div class="scene" id="scene">
    <div class="card3d" id="card3d">
      <div class="face back"></div>
      <div class="face">
        <?php if ($photoUrl): ?>
          <img class="photo" src="<?= e($photoUrl) ?>" alt="Foto <?= e($p['name']) ?>">
        <?php else: ?>
          <div class="photo"><?= e(mb_substr($firstName, 0, 1)) ?></div>
        <?php endif; ?>
        <div class="badge">
          <strong><?= e($p['name']) ?></strong>
          <small><?= e($p['org_role']) ?></small>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="about">
  <div class="section-title"><h2>Tentang Saya</h2><span></span></div>
  <p class="about-text"><?= e($p['bio']) ?></p>
  <div class="skills">
    <?php foreach ($skills as $s): ?>
      <span class="skill"><?= e($s) ?></span>
    <?php endforeach; ?>
  </div>
  <div class="grid" style="margin-top:50px">
    <div class="info-card" data-tilt>
      <div class="ico">🎓</div>
      <h3>Pendidikan</h3>
      <p><?= e($p['prodi']) ?><br><?= e($p['kampus']) ?></p>
    </div>
    <div class="info-card" data-tilt>
      <div class="ico">💻</div>
      <h3>Fokus Belajar</h3>
      <p>Konsentrasi Pemrograman Web di DIMENSI</p>
    </div>
    <div class="info-card" data-tilt>
      <div class="ico">🍽️</div>
      <h3>Pengalaman Kerja</h3>
      <p><strong><?= e($p['job']) ?></strong><br><?= e($p['job_desc']) ?></p>
    </div>
  </div>
</section>

<section id="organisasi">
  <div class="section-title"><h2>Organisasi</h2><span></span></div>
  <div class="grid">
    <div class="info-card" data-tilt>
      <div class="ico">🌸</div>
      <h3><?= e($p['org']) ?></h3>
      <p><?= e($p['org_role']) ?></p>
    </div>
  </div>
</section>

<section id="projects">
  <div class="section-title"><h2>Proyek Saya</h2><span></span></div>
  <div class="grid" id="projectGrid">
    <p class="empty">Memuat proyek…</p>
  </div>
</section>

<section id="contact">
  <div class="contact-wrap">
    <h2>Mari Berkolaborasi</h2>
    <p>Punya ide proyek web atau ingin berdiskusi? Hubungi saya lewat WhatsApp atau Instagram.</p>
    <div class="contact-btns">
      <a class="btn" href="<?= e($waLink) ?>" target="_blank" rel="noopener">WhatsApp</a>
      <a class="btn ghost" href="https://instagram.com/<?= e($igUser) ?>" target="_blank" rel="noopener">Instagram</a>
    </div>
  </div>
</section>

<footer>© <?= date('Y') ?> <?= e($p['name']) ?> · Dibuat dengan 💖</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
