<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (is_admin()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $error = 'Sesi kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    } elseif (hash_equals(ADMIN_USERNAME, $user) && password_verify($pass, ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        header('Location: index.php');
        exit;
    } else {
        sleep(1); // perlambat percobaan tebak sandi
        $error = 'Nama pengguna atau kata sandi salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — Portofolio</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@800&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
<header class="admin-head"><h1>✿ Admin Portofolio</h1></header>
<div class="login-box">
  <div class="acard">
    <h2>Masuk</h2>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="login.php">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label for="username">Nama pengguna</label>
      <input id="username" name="username" required autocomplete="username">
      <label for="password">Kata sandi</label>
      <input id="password" type="password" name="password" required autocomplete="current-password">
      <button class="btn" type="submit">Masuk</button>
    </form>
  </div>
</div>
</body>
</html>
