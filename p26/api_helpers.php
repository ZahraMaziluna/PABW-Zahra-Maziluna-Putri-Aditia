<?php
declare(strict_types=1);

function kirim_json(mixed $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function baca_json(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        kirim_json(['galat' => 'JSON tidak valid.'], 400);
    }
    $data = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        kirim_json(['galat' => 'JSON tidak valid.'], 400);
    }
    return $data;
}

function ambil_bearer_token(): ?string {
    $header = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';
    if ($header === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $k => $v) {
            if (strtolower((string) $k) === 'authorization') {
                $header = (string) $v;
                break;
            }
        }
    }
    $header = trim($header);
    if ($header === '') return null;
    if (preg_match('/^Bearer\s+(.+)$/i', $header, $m)) {
        $tok = trim($m[1]);
        return $tok !== '' ? $tok : null;
    }
    return $header;
}

function peran_dari_token(array $env): string {
    $token = ambil_bearer_token();
    if ($token === null) kirim_json(['galat' => 'Token tidak ada.'], 401);

    $tokenAdmin = (string) ($env['API_TOKEN_ADMIN'] ?? '');
    $tokenBaca  = (string) ($env['API_TOKEN_BACA'] ?? '');

    if ($tokenAdmin !== '' && hash_equals($tokenAdmin, $token)) return 'admin';
    if ($tokenBaca !== '' && hash_equals($tokenBaca, $token)) return 'baca';

    kirim_json(['galat' => 'Token tidak valid.'], 401);
}

function wajib_peran(string $peran, array $diizinkan): void {
    if (!in_array($peran, $diizinkan, true)) {
        kirim_json(['galat' => 'Akses ditolak: peran tidak memiliki izin untuk aksi ini.'], 403);
    }
}

set_exception_handler(function (Throwable $e): void {
    $isDev = isset($GLOBALS['env']['APP_ENV']) && $GLOBALS['env']['APP_ENV'] === 'development';
    $payload = ['galat' => 'Terjadi kesalahan pada server.'];
    if ($isDev) $payload['rinci'] = $e->getMessage();
    kirim_json($payload, 500);
});
