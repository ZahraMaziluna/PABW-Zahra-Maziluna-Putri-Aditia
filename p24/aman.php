<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

$q = $_GET['q'] ?? '';
$pw = $_GET['pw'] ?? '';
$hash = password_hash($pw, PASSWORD_DEFAULT);

echo '<p>Hasil pencarian: ' . e($q) . '</p>';
echo '<p>Hash kata sandi (bcrypt, ' . strlen($hash) . ' karakter): ' . e($hash) . '</p>';
echo '<p>Hasil password_verify: ' . (password_verify($pw, $hash) ? 'true (Cocok)' : 'false (Tidak cocok)') . '</p>';
