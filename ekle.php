<?php
require __DIR__ . '/baglan.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol($_POST['csrf'] ?? null);
    $resimYolu = '';
    if (!empty($_FILES['resim']['tmp_name']) && $_FILES['resim']['error'] === UPLOAD_ERR_OK) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['resim']['tmp_name']);
        $izinli = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (isset($izinli[$mime]) && $_FILES['resim']['size'] <= 3 * 1024 * 1024) {
            $ad = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $izinli[$mime];
            move_uploaded_file($_FILES['resim']['tmp_name'], __DIR__ . '/' . $ad);
            $resimYolu = $ad;
        }
    }
    $stmt = $pdo->prepare('INSERT INTO arabalar (marka, model, yil, yakit, fiyat, resim) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([trim($_POST['marka']), trim($_POST['model']), (int)$_POST['yil'], $_POST['yakit'], (int)$_POST['fiyat'], $resimYolu]);
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Araba Ekle</title></head><body>
<h1>Yeni Araba Ekle</h1>
<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input name="marka" required placeholder="Marka">
  <input name="model" required placeholder="Model">
  <input name="yil" type="number" required placeholder="Yıl">
  <select name="yakit"><option>Benzin</option><option>Dizel</option><option>Hibrit</option><option>Elektrik</option></select>
  <input name="fiyat" type="number" required placeholder="Fiyat">
  <input name="resim" type="file" accept="image/jpeg,image/png,image/webp">
  <button type="submit">Kaydet</button>
</form></body></html>
