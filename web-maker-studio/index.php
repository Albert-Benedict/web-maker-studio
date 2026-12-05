<?php
require_once __DIR__ . '/config/db.php';

$contactFeedback = '';
$contactError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'contact') {
    $senderName = trim($_POST['sender_name'] ?? '');
    $senderEmail = trim($_POST['sender_email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($senderName === '' || !filter_var($senderEmail, FILTER_VALIDATE_EMAIL) || $message === '') {
        $contactError = true;
        $contactFeedback = 'Mohon lengkapi nama, email valid, dan pesan Anda.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO messages (sender_name, sender_email, message) VALUES (:sender_name, :sender_email, :message)'
        );
        $stmt->execute([
            'sender_name' => $senderName,
            'sender_email' => $senderEmail,
            'message' => $message,
        ]);
        $contactFeedback = 'Pesan terkirim. Tim Web Maker Studio akan segera merespons.';
    }
}

$servicesStmt = $pdo->query("SELECT * FROM services WHERE status = 'active' ORDER BY id DESC");
$services = $servicesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Web Maker Studio</title>
  <link rel="stylesheet" href="/web-maker-studio/assets/css/style.css">
</head>
<body>
  <header class="navbar">
    <div class="container nav-inner">
      <a href="/web-maker-studio/index.php" class="brand">Web Maker Studio</a>
      <nav class="nav-links">
        <a href="#services">Layanan</a>
        <a href="#contact">Kontak</a>
        <?php if (isLoggedIn()): ?>
          <a href="/web-maker-studio/dashboard.php" class="btn-sm">Dashboard</a>
          <a href="/web-maker-studio/auth/logout.php">Logout</a>
        <?php else: ?>
          <a href="/web-maker-studio/auth/login.php">Login</a>
          <a href="/web-maker-studio/auth/register.php" class="btn-sm">Sign Up</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <section class="hero">
    <div class="container">
      <h1>Bantu Wujudkan Website yang Rapi &amp; Fungsional</h1>
      <p>Web Maker Studio membantu usaha, komunitas, dan kebutuhan proyek membangun website yang jelas alurnya dan mudah dikelola.</p>
      <a href="#services" class="btn">Lihat Layanan</a>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h2>Highlight Studio</h2>
      <div class="carousel">
        <div class="slide active">
          <h3>01 / Web Company Profile</h3>
          <p>Struktur halaman yang jelas untuk memperkenalkan profil dan layanan Anda.</p>
        </div>
        <div class="slide">
          <h3>02 / Sistem &amp; Kelola Data</h3>
          <p>Dilengkapi autentikasi dan pengelolaan data terstruktur di sisi back-end.</p>
        </div>
        <div class="slide">
          <h3>03 / Responsif di Berbagai Layar</h3>
          <p>Nyaman diakses dari desktop maupun perangkat mobile.</p>
        </div>
        <div class="carousel-controls">
          <button type="button" id="prevSlide">&laquo; Prev</button>
          <button type="button" id="nextSlide">Next &raquo;</button>
        </div>
      </div>
    </div>
  </section>

  <section id="services" class="section bg-soft">
    <div class="container">
      <h2>Daftar Layanan</h2>
      <div class="grid">
        <?php foreach ($services as $service): ?>
          <article class="card">
            <span class="badge"><?= htmlspecialchars($service['category']) ?></span>
            <h3><?= htmlspecialchars($service['title']) ?></h3>
            <p class="price"><?= htmlspecialchars($service['price_estimate']) ?></p>
            <p><?= htmlspecialchars($service['summary']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="contact" class="section">
    <div class="container narrow">
      <h2>Contact Us</h2>
      <?php if ($contactFeedback !== ''): ?>
        <div class="alert <?= $contactError ? 'error' : 'success' ?>">
          <?= htmlspecialchars($contactFeedback) ?>
        </div>
      <?php endif; ?>
      <form id="contactForm" method="POST" action="#contact" novalidate>
        <input type="hidden" name="form_type" value="contact">
        <label for="sender_name">Nama</label>
        <input type="text" id="sender_name" name="sender_name" required>

        <label for="sender_email">Email</label>
        <input type="email" id="sender_email" name="sender_email" required>

        <label for="message">Pesan</label>
        <textarea id="message" name="message" rows="4" required></textarea>

        <p id="clientValidationMsg" class="form-error"></p>
        <button type="submit" class="btn">Kirim Pesan</button>
      </form>
    </div>
  </section>

  <footer class="footer">
    <div class="container">
      <p>&copy; <?= date('Y') ?> Web Maker Studio. All rights reserved.</p>
    </div>
  </footer>

  <script src="/web-maker-studio/assets/js/main.js"></script>
</body>
</html>