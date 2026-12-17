<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

$daftar = mhs_semua($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Daftar Mahasiswa P25</title></head>
<body>
<h1>Daftar Mahasiswa</h1>
<p><a href="tambah.php">+ Tambah Mahasiswa</a> | <a href="kategori_index.php">CRUD Tabel Proyek (Kategori Wisata)</a></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Nama</th><th>NIM</th><th>Email</th><th>Tanggal Daftar</th><th>Aksi</th></tr>
  <?php foreach ($daftar as $m): ?>
  <tr>
    <td><?= (int) $m['id'] ?></td>
    <td><?= e($m['nama']) ?></td>
    <td><?= e($m['nim']) ?></td>
    <td><?= e($m['email']) ?></td>
    <td><?= e($m['reg_date']) ?></td>
    <td>
      <a href="edit.php?id=<?= (int) $m['id'] ?>">Edit</a>
      <form method="post" action="hapus.php" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
        <button type="submit">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</body>
</html>
