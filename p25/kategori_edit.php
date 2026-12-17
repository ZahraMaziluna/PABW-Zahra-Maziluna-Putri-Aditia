<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/kategori_repo.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$kat = kat_cari($pdo, $id);
if ($kat === null) {
    http_response_code(404);
    exit('404 Not Found: Data kategori wisata tidak ditemukan.');
}

$nama = $kat['nama_kategori'];
$deskripsi = (string) ($kat['deskripsi'] ?? '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('403 Forbidden: Token CSRF tidak valid.');
    }
    $nama = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $errors = validasi_kategori($nama, $deskripsi);

    if (empty($errors)) {
        kat_ubah($pdo, $id, $nama, $deskripsi);
        header('Location: kategori_index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Kategori Wisata</title></head>
<body>
<h1>Edit Kategori Wisata</h1>
<form method="post" action="">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= $id ?>">
  <p>Nama Kategori: <input type="text" name="nama_kategori" value="<?= e($nama) ?>"> <span style="color:red;"><?= e($errors['nama_kategori'] ?? '') ?></span></p>
  <p>Deskripsi:<br><textarea name="deskripsi" rows="3" cols="40"><?= e($deskripsi) ?></textarea> <span style="color:red;"><?= e($errors['deskripsi'] ?? '') ?></span></p>
  <button type="submit">Simpan Perubahan</button> <a href="kategori_index.php">Batal</a>
</form>
</body>
</html>
