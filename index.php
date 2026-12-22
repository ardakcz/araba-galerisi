<?php
require __DIR__ . '/baglan.php';
$yakit = $_GET['yakit'] ?? '';
$sirala = $_GET['sirala'] ?? 'yeni';
$sayfa = max(1, (int)($_GET['sayfa'] ?? 1));
$limit = 6;
$offset = ($sayfa - 1) * $limit;

$where = [];
$params = [];
if (in_array($yakit, ['Benzin','Dizel','Hibrit','Elektrik'], true)) {
    $where[] = 'yakit = ?';
    $params[] = $yakit;
}
$order = match($sirala) {
    'fiyat_artan' => 'fiyat ASC',
    'fiyat_azalan' => 'fiyat DESC',
    default => 'id DESC'
};
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$sayStmt = $pdo->prepare("SELECT COUNT(*) FROM arabalar $whereSql");
$sayStmt->execute($params);
$toplamSayfa = max(1, (int)ceil($sayStmt->fetchColumn() / $limit));

$stmt = $pdo->prepare("SELECT * FROM arabalar $whereSql ORDER BY $order LIMIT $limit OFFSET $offset");
$stmt->execute($params);
$arabalar = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Araba Galerisi</title></head><body>
<h1>Araba Galerisi</h1>
<form method="GET">
  <select name="yakit">
    <option value="">Tüm Yakıtlar</option>
    <?php foreach (['Benzin','Dizel','Hibrit','Elektrik'] as $y): ?>
      <option value="<?= e($y) ?>" <?= $yakit === $y ? 'selected' : '' ?>><?= e($y) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="sirala">
    <option value="yeni">En Yeni</option>
    <option value="fiyat_artan" <?= $sirala === 'fiyat_artan' ? 'selected' : '' ?>>Fiyat Artan</option>
    <option value="fiyat_azalan" <?= $sirala === 'fiyat_azalan' ? 'selected' : '' ?>>Fiyat Azalan</option>
  </select>
  <button type="submit">Filtrele</button>
</form>
<p><a href="ekle.php">+ Yeni Araba Ekle (Resim Yüklemeli)</a></p>
<ul>
<?php foreach ($arabalar as $a): ?>
  <li>
    <?php if (!empty($a['resim'])): ?><img src="<?= e($a['resim']) ?>" width="140" alt="<?= e($a['marka']) ?>"><?php endif; ?>
    <strong><?= e($a['marka'] . ' ' . $a['model']) ?></strong> (<?= (int)$a['yil'] ?>) — <?= e($a['yakit']) ?> — <?= number_format((int)$a['fiyat'], 0, ',', '.') ?> TL
    <form action="sil.php" method="POST" style="display:inline;">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
      <button type="submit">Sil</button>
    </form>
  </li>
<?php endforeach; ?>
</ul>
<nav>Sayfa: <?php for ($i = 1; $i <= $toplamSayfa; $i++): ?>
  <a href="?yakit=<?= urlencode($yakit) ?>&sirala=<?= urlencode($sirala) ?>&sayfa=<?= $i ?>"><?= $i ?></a>
<?php endfor; ?></nav>
</body></html>
