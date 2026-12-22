<?php
require __DIR__ . '/baglan.php';
$kat = $_GET['kategori'] ?? '';
if (in_array($kat, ['Genel','Sinav','Etkinlik','Acil'], true)) {
    $stmt = $pdo->prepare('SELECT * FROM duyurular WHERE kategori = ? ORDER BY tarih DESC');
    $stmt->execute([$kat]);
} else {
    $stmt = $pdo->query('SELECT * FROM duyurular ORDER BY tarih DESC');
}
$duyurular = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Duyuru Panosu</title></head><body>
<h1>Duyuru Panosu</h1>
<p><a href="ekle.php">+ Yeni Duyuru Ekle</a></p>
<?php foreach ($duyurular as $duy): ?>
  <article style="border:1px solid #ccc;padding:12px;margin-bottom:10px;border-radius:8px;">
    <strong>[<?= e($duy['kategori']) ?>] <?= e($duy['baslik']) ?></strong>
    <p><?= nl2br(e($duy['icerik'])) ?></p>
    <form action="sil.php" method="POST">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$duy['id'] ?>">
      <button type="submit">Sil</button>
    </form>
  </article>
<?php endforeach; ?>
</body></html>
