<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
$users = require __DIR__ . '/users.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        http_response_code(403);
        exit('403 Forbidden: Token CSRF tidak valid.');
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && password_verify($password, $users[$username])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        header('Location: dasbor.php');
        exit;
    } else {
        $error = 'Username atau kata sandi salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Login P24</title></head>
<body>
<h1>Login</h1>
<?php if ($error !== ''): ?><p style="color:red;"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="">
  <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
  <p><label>Username: <input type="text" name="username" required></label></p>
  <p><label>Password: <input type="password" name="password" required></label></p>
  <button type="submit">Masuk</button>
</form>
<p><small>Akun latihan: username <code>admin</code>, password <code>rahasia123</code></small></p>
</body>
</html>
