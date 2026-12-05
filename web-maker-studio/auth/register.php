<?php
require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = 'Isi nama, email valid, dan password minimal 6 karakter.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
            );
            $insert->execute([
                'name' => $name,
                'email' => $email,
                'password_hash' => $passwordHash,
            ]);
            $success = 'Registrasi berhasil. Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Web Maker Studio</title>
  <link rel="stylesheet" href="/web-maker-studio/assets/css/style.css">
</head>
<body class="auth-page">
  <div class="auth-box">
    <h1>Daftar Akun</h1>
    <p>Web Maker Studio</p>
    <?php if ($error !== ''): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success !== ''): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <form method="POST">
      <label>Nama</label>
      <input type="text" name="name" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password (min. 6 karakter)</label>
      <input type="password" name="password" required>
      <button type="submit" class="btn">Sign Up</button>
    </form>
    <p class="auth-link">Sudah punya akun? <a href="/web-maker-studio/auth/login.php">Login</a> | <a href="/web-maker-studio/index.php">Beranda</a></p>
  </div>
</body>
</html>