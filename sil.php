<?php
require __DIR__ . '/baglan.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol($_POST['csrf'] ?? null);
    $stmt = $pdo->prepare('DELETE FROM arabalar WHERE id = ?');
    $stmt->execute([(int)($_POST['id'] ?? 0)]);
}
header('Location: index.php'); exit;
