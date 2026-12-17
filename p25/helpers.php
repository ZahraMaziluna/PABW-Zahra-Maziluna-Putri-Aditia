<?php
declare(strict_types=1);

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function validasi_mhs(string $nama, string $nim, string $email): array {
    $errors = [];
    if (trim($nama) === '') $errors['nama'] = 'Nama wajib diisi.';
    if (!preg_match('/^\d{8}$/', trim($nim))) $errors['nim'] = 'NIM harus 8 digit angka.';
    if (!filter_var(trim($email), FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Format email tidak valid.';
    return $errors;
}

function validasi_kategori(string $nama, string $deskripsi): array {
    $errors = [];
    if (trim($nama) === '') {
        $errors['nama_kategori'] = 'Nama kategori wajib diisi.';
    } elseif (mb_strlen(trim($nama)) > 100) {
        $errors['nama_kategori'] = 'Nama kategori maksimal 100 karakter.';
    }
    if (mb_strlen(trim($deskripsi)) > 500) {
        $errors['deskripsi'] = 'Deskripsi maksimal 500 karakter.';
    }
    return $errors;
}
