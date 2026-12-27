-- ============================================================
-- Database Portofolio Raning Anggraeni
-- Cara import: buka phpMyAdmin > Import > pilih file ini
-- atau jalankan: mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS portfolio_raning
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_raning;

DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS profile;

CREATE TABLE profile (
  id          TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  name        VARCHAR(120)  NOT NULL,
  tagline     VARCHAR(200)  NULL,
  bio         TEXT          NULL,
  photo       VARCHAR(255)  NULL,
  prodi       VARCHAR(120)  NULL,
  kampus      VARCHAR(120)  NULL,
  org         VARCHAR(160)  NULL,
  org_role    VARCHAR(200)  NULL,
  job         VARCHAR(120)  NULL,
  job_desc    VARCHAR(255)  NULL,
  phone       VARCHAR(30)   NULL,
  instagram   VARCHAR(60)   NULL,
  skills      VARCHAR(500)  NULL,
  updated_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE projects (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200)  NOT NULL,
  description TEXT          NOT NULL,
  category    VARCHAR(80)   NULL,
  link        VARCHAR(255)  NULL,
  image       VARCHAR(255)  NULL,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO profile (id, name, tagline, bio, photo, prodi, kampus, org, org_role, job, job_desc, phone, instagram, skills) VALUES (
  1,
  'Raning Anggraeni',
  'Mahasiswa Teknik Informatika · Pemrograman Web',
  'Mahasiswa Teknik Informatika S1 yang aktif berorganisasi dan terus belajar membangun website yang rapi, fungsional, dan indah. Saya juga menjalani pekerjaan di bidang Food and Beverage sambil berkuliah.',
  NULL,
  'Teknik Informatika (S1)',
  'Universitas Dipa Makassar',
  'DIMENSI (Dipanegara Management Study)',
  'Anggota Muda Dimensi Training 25 · Fokus Pemrograman Web',
  'Food and Beverage (F&B)',
  'Bekerja di bidang F&B sambil menjalani studi dan aktif berorganisasi.',
  '081343672411',
  'raning.aning.7',
  'HTML, CSS, JavaScript, PHP, MySQL, Web Design, Teamwork, Komunikasi'
);

INSERT INTO projects (title, description, category, link) VALUES
  ('Contoh Proyek Website', 'Ini contoh proyek. Hapus atau edit lewat halaman admin.', 'Web Development', NULL);
