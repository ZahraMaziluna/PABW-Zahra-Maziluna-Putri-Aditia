<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

$nama = '';
$email = '';
$pesan = '';
$errors = [];
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($nama === '') $errors['nama'] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format email tidak valid.';
    if ($pesan === '') $errors['pesan'] = 'Pesan wajib diisi.';

    if (empty($errors)) $sukses = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Kontak P24</title></head>
<body>
<h1>Form Kontak</h1>
<?php if ($sukses): ?>
  <div style="padding:10px;border:1px solid green;margin-bottom:12px;">
    <strong>Pesan berhasil dikirim!</strong><br>
    Nama: <?= e($nama) ?><br>
    Email: <?= e($email) ?><br>
    Pesan: <?= e($pesan) ?>
  </div>
<?php endif; ?>
<form method="post" action="">
  <p><label>Nama: <input type="text" name="nama" value="<?= e($nama) ?>"></label>
    <?php if (isset($errors['nama'])): ?><span style="color:red;"><?= e($errors['nama']) ?></span><?php endif; ?></p>
  <p><label>Email: <input type="text" name="email" value="<?= e($email) ?>"></label>
    <?php if (isset($errors['email'])): ?><span style="color:red;"><?= e($errors['email']) ?></span><?php endif; ?></p>
  <p><label>Pesan:<br><textarea name="pesan" rows="4" cols="40"><?= e($pesan) ?></textarea></label>
    <?php if (isset($errors['pesan'])): ?><span style="color:red;"><?= e($errors['pesan']) ?></span><?php endif; ?></p>
  <button type="submit">Kirim</button>
</form>
</body>
</html>
