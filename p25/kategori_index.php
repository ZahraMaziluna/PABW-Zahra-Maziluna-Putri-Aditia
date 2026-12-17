<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/kategori_repo.php';

$daftar = kat_semua($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kategori Wisata — Proyek Fokus IMO</title></head>
<body>
<h1>Daftar Kategori Wisata (Proyek Fokus IMO)</h1>
<p><a href="kategori_tambah.php">+ Tambah Kategori</a> | <a href="index.php">Kembali ke Mahasiswa</a></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Nama Kategori</th><th>Deskripsi</th><th>Aksi</th></tr>
  <?php foreach ($daftar as $k): ?>
  <tr>
    <td><?= (int) $k['kategori_id'] ?></td>
    <td><?= e($k['nama_kategori']) ?></td>
    <td><?= e((string) ($k['deskripsi'] ?? '-')) ?></td>
    <td>
      <a href="kategori_edit.php?id=<?= (int) $k['kategori_id'] ?>">Edit</a>
      <form method="post" action="kategori_hapus.php" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?');">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $k['kategori_id'] ?>">
        <button type="submit">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
