<?php
declare(strict_types=1);

function mhs_semua(PDO $pdo): array {
    return $pdo->query('SELECT id, nama, nim, email, reg_date FROM mahasiswa ORDER BY id ASC')->fetchAll();
}

function mhs_cari(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT id, nama, nim, email, reg_date FROM mahasiswa WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function mhs_tambah(PDO $pdo, string $nama, string $nim, string $email): int {
    $stmt = $pdo->prepare('INSERT INTO mahasiswa (nama, nim, email) VALUES (?, ?, ?)');
    $stmt->execute([$nama, $nim, $email]);
    return (int) $pdo->lastInsertId();
}

function mhs_ubah(PDO $pdo, int $id, string $nama, string $nim, string $email): void {
    $stmt = $pdo->prepare('UPDATE mahasiswa SET nama = ?, nim = ?, email = ? WHERE id = ?');
    $stmt->execute([$nama, $nim, $email, $id]);
}

function mhs_hapus(PDO $pdo, int $id): void {
    $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE id = ?');
    $stmt->execute([$id]);
}
