<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('403 Forbidden: Permintaan logout tidak valid.');
}

session_unset();
session_destroy();
header('Location: login.php');
exit;
