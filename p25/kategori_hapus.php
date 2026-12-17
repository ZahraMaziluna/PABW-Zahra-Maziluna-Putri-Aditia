<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/kategori_repo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('403 Forbidden: Permintaan hapus harus memakai POST bertoken CSRF.');
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) kat_hapus($pdo, $id);
header('Location: kategori_index.php');
exit;
