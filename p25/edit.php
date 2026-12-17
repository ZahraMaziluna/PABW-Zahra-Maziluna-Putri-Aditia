<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$mhs = mhs_cari($pdo, $id);
if ($mhs === null) {
    http_response_code(404);
    exit('404 Not Found: Data mahasiswa tidak ditemukan.');
}

$nama = $mhs['nama'];
$nim = $mhs['nim'];
$email = $mhs['email'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('403 Forbidden: Token CSRF tidak valid.');
    }
    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $errors = validasi_mhs($nama, $nim, $email);

    if (empty($errors)) {
        mhs_ubah($pdo, $id, $nama, $nim, $email);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Mahasiswa</title></head>
<body>
<h1>Edit Mahasiswa</h1>
<form method="post" action="">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="id" value="<?= $id ?>">
  <p>Nama: <input type="text" name="nama" value="<?= e($nama) ?>"> <span style="color:red;"><?= e($errors['nama'] ?? '') ?></span></p>
  <p>NIM (8 digit): <input type="text" name="nim" value="<?= e($nim) ?>"> <span style="color:red;"><?= e($errors['nim'] ?? '') ?></span></p>
  <p>Email: <input type="text" name="email" value="<?= e($email) ?>"> <span style="color:red;"><?= e($errors['email'] ?? '') ?></span></p>
  <button type="submit">Simpan Perubahan</button> <a href="index.php">Batal</a>
</form>
</body>
</html>
