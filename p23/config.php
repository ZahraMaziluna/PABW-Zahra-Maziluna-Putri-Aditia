<?php
$env = parse_ini_file(__DIR__ . '/.env');
if ($env === false) {
    die('Gagal membaca berkas .env');
}
