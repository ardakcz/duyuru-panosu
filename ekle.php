<?php
require __DIR__ . '/baglan.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_kontrol($_POST['csrf'] ?? null);
    $stmt = $pdo->prepare('INSERT INTO duyurular (baslik, kategori, icerik) VALUES (?, ?, ?)');
    $stmt->execute([trim($_POST['baslik']), $_POST['kategori'], trim($_POST['icerik'])]);
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Duyuru Ekle</title></head><body>
<h1>Yeni Duyuru</h1>
<form method="POST">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input name="baslik" required placeholder="Başlık">
  <select name="kategori"><option>Genel</option><option>Sinav</option><option>Etkinlik</option><option>Acil</option></select>
  <textarea name="icerik" required placeholder="Duyuru içeriği"></textarea>
  <button type="submit">Yayınla</button>
</form></body></html>
