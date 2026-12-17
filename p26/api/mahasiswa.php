<?php
declare(strict_types=1);

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../mahasiswa_repo.php';

function isian_mhs(array $body): array {
    $nama  = is_string($body['nama'] ?? null) ? trim($body['nama']) : '';
    $nim   = is_string($body['nim'] ?? null) ? trim($body['nim']) : (is_int($body['nim'] ?? null) ? (string) $body['nim'] : '');
    $email = is_string($body['email'] ?? null) ? trim($body['email']) : '';

    $errors = validasi_mhs($nama, $nim, $email);
    if (!empty($errors)) kirim_json(['galat' => 'Validasi gagal.', 'rinci' => $errors], 422);
    return [$nama, $nim, $email];
}

function baca_id_query(bool $wajib): ?int {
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
        $id = baca_id_query(false);
        if ($id === null) kirim_json(['data' => mhs_semua($pdo)], 200);
        $row = mhs_cari($pdo, $id);
        if ($row === null) kirim_json(['galat' => 'Data mahasiswa tidak ditemukan.'], 404);
        kirim_json(['data' => $row], 200);

    case 'POST':
        wajib_peran($peran, ['admin']);
        [$nama, $nim, $email] = isian_mhs(baca_json());
        $idBaru = mhs_tambah($pdo, $nama, $nim, $email);
        kirim_json(['data' => mhs_cari($pdo, $idBaru)], 201);

    case 'PUT':
        wajib_peran($peran, ['admin']);
        $id = baca_id_query(true);
        if (mhs_cari($pdo, $id) === null) kirim_json(['galat' => 'Data mahasiswa tidak ditemukan.'], 404);
        [$nama, $nim, $email] = isian_mhs(baca_json());
        mhs_ubah($pdo, $id, $nama, $nim, $email);
        kirim_json(['data' => mhs_cari($pdo, $id)], 200);

    case 'DELETE':
        wajib_peran($peran, ['admin']);
        $id = baca_id_query(true);
        if (mhs_cari($pdo, $id) === null) kirim_json(['galat' => 'Data mahasiswa tidak ditemukan.'], 404);
        mhs_hapus($pdo, $id);
        kirim_json(['pesan' => 'Data mahasiswa berhasil dihapus.', 'id' => $id], 200);

    default:
        header('Allow: GET, POST, PUT, DELETE');
        kirim_json(['galat' => 'Metode HTTP tidak diizinkan.'], 405);
}
