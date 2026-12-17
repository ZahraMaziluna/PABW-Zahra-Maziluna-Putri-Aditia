<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Dasbor P24</title></head>
<body>
<h1>Dasbor</h1>
<p>Selamat datang, <strong><?= e($_SESSION['user']) ?></strong>!</p>
<form method="post" action="logout.php">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <button type="submit">Logout</button>
</form>
</body>
</html>
