<?php
require_once __DIR__ . '/config/db.php';
requireLogin();

$services = $pdo->query('SELECT * FROM services ORDER BY id DESC')->fetchAll();
$messages = $pdo->query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Web Maker Studio</title>
  <link rel="stylesheet" href="/web-maker-studio/assets/css/style.css">
</head>
<body>
  <header class="navbar">
    <div class="container nav-inner">
      <a href="/web-maker-studio/index.php" class="brand">Web Maker Studio</a>
      <nav class="nav-links">
        <span>Halo, <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?></span>
        <a href="/web-maker-studio/index.php">Lihat Web</a>
        <a href="/web-maker-studio/auth/logout.php">Logout</a>
      </nav>
    </div>
  </header>

  <main class="container section">
    <h1>Dashboard Kelola Layanan</h1>

    <section class="box">
      <h2>Tambah Layanan Baru</h2>
      <form method="POST" action="/web-maker-studio/services/create.php" class="grid-form">
        <input type="text" name="title" placeholder="Judul layanan" required>
        <input type="text" name="category" placeholder="Kategori (mis. Web App)" required>
        <input type="text" name="price_estimate" placeholder="Estimasi harga" required>
        <select name="status">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
        <textarea name="summary" rows="2" placeholder="Ringkasan layanan" class="full-col" required></textarea>
        <button type="submit" class="btn full-col">Tambah Layanan</button>
      </form>
    </section>

    <section class="box">
      <h2>Daftar Layanan</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Estimasi</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($services as $row): ?>
              <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td><?= htmlspecialchars($row['price_estimate']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td class="actions">
                  <a href="/web-maker-studio/services/edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
                  <form method="POST" action="/web-maker-studio/services/delete.php" class="inline-form">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <button type="submit" class="link-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="box">
      <h2>Pesan Contact Us</h2>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Nama</th>
              <th>Email</th>
              <th>Pesan</th>
              <th>Waktu</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($messages as $msg): ?>
              <tr>
                <td><?= htmlspecialchars($msg['sender_name']) ?></td>
                <td><?= htmlspecialchars($msg['sender_email']) ?></td>
                <td><?= htmlspecialchars($msg['message']) ?></td>
                <td><?= htmlspecialchars($msg['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>