<?php
declare(strict_types=1);

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../kategori_repo.php';

function isian_kategori(array $body): array {
    $nama = is_string($body['nama_kategori'] ?? null) ? trim($body['nama_kategori']) : '';
    $deskripsi = is_string($body['deskripsi'] ?? null) ? trim($body['deskripsi']) : '';
    $errors = validasi_kategori($nama, $deskripsi);
    if (!empty($errors)) kirim_json(['galat' => 'Validasi gagal.', 'rinci' => $errors], 422);
    return [$nama, $deskripsi !== '' ? $deskripsi : null];
}

function baca_id_kategori(bool $wajib): ?int {
    if (!array_key_exists('id', $_GET)) {
        if ($wajib) kirim_json(['galat' => 'Parameter id wajib disertakan.'], 400);
        return null;
    }
    $rawId = (string) $_GET['id'];
    if ($rawId === '' || !ctype_digit($rawId) || (int) $rawId <= 0) {
        kirim_json(['galat' => 'Parameter id harus berupa angka bulat positif.'], 400);
    }
    return (int) $rawId;
}

$peran  = peran_dari_token($env);
$metode = $_SERVER['REQUEST_METHOD'] ?? 'GET';

switch ($metode) {
    case 'GET':
        $id = baca_id_kategori(false);
        if ($id === null) kirim_json(['data' => kat_semua($pdo)], 200);
        $row = kat_cari($pdo, $id);
        if ($row === null) kirim_json(['galat' => 'Data kategori wisata tidak ditemukan.'], 404);
        kirim_json(['data' => $row], 200);

    case 'POST':
        wajib_peran($peran, ['admin']);
        [$nama, $deskripsi] = isian_kategori(baca_json());
        try {
            $idBaru = kat_tambah($pdo, $nama, $deskripsi);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') kirim_json(['galat' => 'Nama kategori sudah terdaftar.'], 409);
            throw $e;
        }
        kirim_json(['data' => kat_cari($pdo, $idBaru)], 201);

    case 'PUT':
        wajib_peran($peran, ['admin']);
        $id = baca_id_kategori(true);
        if (kat_cari($pdo, $id) === null) kirim_json(['galat' => 'Data kategori wisata tidak ditemukan.'], 404);
        [$nama, $deskripsi] = isian_kategori(baca_json());
        try {
            kat_ubah($pdo, $id, $nama, $deskripsi);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') kirim_json(['galat' => 'Nama kategori sudah terdaftar.'], 409);
            throw $e;
        }
        kirim_json(['data' => kat_cari($pdo, $id)], 200);

    case 'DELETE':
        wajib_peran($peran, ['admin']);
        $id = baca_id_kategori(true);
        if (kat_cari($pdo, $id) === null) kirim_json(['galat' => 'Data kategori wisata tidak ditemukan.'], 404);
        kat_hapus($pdo, $id);
        kirim_json(['pesan' => 'Data kategori wisata berhasil dihapus.', 'id' => $id], 200);

    default:
        header('Allow: GET, POST, PUT, DELETE');
        kirim_json(['galat' => 'Metode HTTP tidak diizinkan.'], 405);
}
