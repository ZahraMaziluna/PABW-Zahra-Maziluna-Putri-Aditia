<?php
declare(strict_types=1);

function kat_semua(PDO $pdo): array {
    return $pdo->query('SELECT kategori_id, nama_kategori, deskripsi FROM kategori_wisata ORDER BY kategori_id ASC')->fetchAll();
}

function kat_cari(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT kategori_id, nama_kategori, deskripsi FROM kategori_wisata WHERE kategori_id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function kat_tambah(PDO $pdo, string $nama, ?string $deskripsi): int {
    $stmt = $pdo->prepare('INSERT INTO kategori_wisata (nama_kategori, deskripsi) VALUES (?, ?)');
    $stmt->execute([$nama, ($deskripsi !== null && $deskripsi !== '') ? $deskripsi : null]);
    return (int) $pdo->lastInsertId();
}

function kat_ubah(PDO $pdo, int $id, string $nama, ?string $deskripsi): void {
    $stmt = $pdo->prepare('UPDATE kategori_wisata SET nama_kategori = ?, deskripsi = ? WHERE kategori_id = ?');
    $stmt->execute([$nama, ($deskripsi !== null && $deskripsi !== '') ? $deskripsi : null, $id]);
}

function kat_hapus(PDO $pdo, int $id): void {
    $stmt = $pdo->prepare('DELETE FROM kategori_wisata WHERE kategori_id = ?');
    $stmt->execute([$id]);
}
