# Portofolio Raning Anggraeni (PHP + JavaScript + MySQL)

## Struktur folder
```
portfolio-raning/
├── index.php              Halaman utama portofolio
├── config.php             Konfigurasi database & akun admin
├── database.sql           Struktur database + data awal
├── api/projects.php       API publik daftar proyek (JSON)
├── admin/
│   ├── login.php          Halaman login
│   ├── index.php          Dashboard admin
│   ├── api.php            API admin (simpan profil, upload, hapus)
│   └── logout.php
├── includes/bootstrap.php Koneksi DB & fungsi bantu
├── assets/css/style.css
├── assets/js/main.js      Script halaman utama
├── assets/js/admin.js     Script dashboard admin
└── uploads/               Tempat gambar yang diupload
```

## Cara instalasi (XAMPP / Laragon / hosting)
1. Salin folder `portfolio-raning` ke `htdocs` (XAMPP) atau `www` (Laragon), atau ke `public_html` di hosting.
2. Import **database.sql** lewat phpMyAdmin (tab Import), atau jalankan `mysql -u root -p < database.sql`.
3. Edit **config.php**:
   - `DB_USER` dan `DB_PASS` sesuai database kamu.
   - `ADMIN_PASSWORD_HASH` (lihat langkah 4).
4. Buat hash kata sandi baru di terminal:
   ```
   php -r "echo password_hash('KATA_SANDI_KAMU', PASSWORD_DEFAULT);"
   ```
   Tempel hasilnya ke `ADMIN_PASSWORD_HASH`. Nama pengguna default: `admin`.
5. Pastikan folder `uploads/` bisa ditulis oleh server (di Linux: `chmod 755 uploads` atau sesuai hosting).
6. Buka:
   - Website: `http://localhost/portfolio-raning/`
   - Admin: `http://localhost/portfolio-raning/admin/login.php`

## Fitur admin
- Edit profil: nama, tagline, bio, foto, organisasi, pekerjaan, WA, Instagram, dan keahlian.
- Upload proyek: judul, kategori, deskripsi, link, dan gambar (JPG/PNG/GIF/WEBP, maks 3 MB).
- Hapus proyek (gambar ikut terhapus).

## Keamanan yang sudah diterapkan
- Kata sandi disimpan dalam bentuk hash (`password_verify`).
- Proteksi CSRF pada semua form dan API admin.
- Query database memakai prepared statement (PDO).
- Semua output di-escape (`e()`) untuk mencegah XSS.
- Gambar divalidasi isinya, bukan hanya ekstensinya; folder `uploads/` tidak bisa menjalankan PHP.

## Catatan
- Untuk hosting publik, ganti `DB_USER`/`DB_PASS` dan gunakan kata sandi admin yang kuat.
- Jika gambar profil/proyek tidak tampil, cek izin folder `uploads/`.
