<?php
require_once __DIR__ . '/../config/db.php';
requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
    ?? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /web-maker-studio/dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $priceEstimate = trim($_POST['price_estimate'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($title !== '' && $category !== '' && $priceEstimate !== '' && $summary !== '') {
        $stmt = $pdo->prepare(
            'UPDATE services
             SET title = :title, category = :category, price_estimate = :price_estimate,
                 summary = :summary, status = :status
             WHERE id = :id'
        );
        $stmt->execute([
            'title' => $title,
            'category' => $category,
            'price_estimate' => $priceEstimate,
            'summary' => $summary,
            'status' => $status,
            'id' => $id,
        ]);
    }
    header('Location: /web-maker-studio/dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM services WHERE id = :id');
$stmt->execute(['id' => $id]);
$service = $stmt->fetch();

if (!$service) {
    header('Location: /web-maker-studio/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Layanan - Web Maker Studio</title>
  <link rel="stylesheet" href="/web-maker-studio/assets/css/style.css">
</head>
<body>
  <div class="container narrow section">
    <h1>Edit Layanan</h1>
    <form method="POST">
      <input type="hidden" name="id" value="<?= (int)$service['id'] ?>">
      <label>Judul Layanan</label>
      <input type="text" name="title" value="<?= htmlspecialchars($service['title']) ?>" required>
      <label>Kategori</label>
      <input type="text" name="category" value="<?= htmlspecialchars($service['category']) ?>" required>
      <label>Estimasi Harga</label>
      <input type="text" name="price_estimate" value="<?= htmlspecialchars($service['price_estimate']) ?>" required>
      <label>Ringkasan</label>
      <textarea name="summary" rows="3" required><?= htmlspecialchars($service['summary']) ?></textarea>
      <label>Status</label>
      <select name="status">
        <option value="active" <?= $service['status'] === 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $service['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
      <div class="form-actions">
        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="/web-maker-studio/dashboard.php" class="btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</body>
</html>