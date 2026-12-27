<?php
// ============================================================
// KONFIGURASI — sesuaikan dengan server kamu
// ============================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_raning');
define('DB_USER', 'root');        // ganti sesuai user database
define('DB_PASS', '');            // ganti sesuai password database
define('DB_CHARSET', 'utf8mb4');

// Akun admin
define('ADMIN_USERNAME', 'admin');
// Hash kata sandi. Buat hash baru dengan perintah:
// php -r "echo password_hash('KATA_SANDI_BARU', PASSWORD_DEFAULT);"
define('ADMIN_PASSWORD_HASH', '$2y$10$WSsBDdf8o.yMsRsr/sMq3ODmXbPUieZgiAuToOM1J9WF49MqXPpZW');

// Upload
define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024); // 3 MB
