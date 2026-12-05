<?php
require_once __DIR__ . '/../config/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $priceEstimate = trim($_POST['price_estimate'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

    if ($title !== '' && $category !== '' && $priceEstimate !== '' && $summary !== '') {
        $stmt = $pdo->prepare(
            'INSERT INTO services (title, category, price_estimate, summary, status)
             VALUES (:title, :category, :price_estimate, :summary, :status)'
        );
        $stmt->execute([
            'title' => $title,
            'category' => $category,
            'price_estimate' => $priceEstimate,
            'summary' => $summary,
            'status' => $status,
        ]);
    }
}

header('Location: /web-maker-studio/dashboard.php');
exit;