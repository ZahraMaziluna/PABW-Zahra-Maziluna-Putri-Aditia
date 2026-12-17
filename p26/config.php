<?php
declare(strict_types=1);

$envPath = __DIR__ . '/.env';
if (!is_readable($envPath)) {
    throw new RuntimeException('Berkas .env tidak ditemukan atau tidak dapat dibaca.');
}

$env = parse_ini_file($envPath);
if ($env === false) {
    throw new RuntimeException('Gagal membaca konfigurasi .env.');
}
