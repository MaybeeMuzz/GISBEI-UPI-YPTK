<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json; charset=utf-8');

$user = current_user();
if (!$user || !can('show_qr', $user)) {
    http_response_code(403);
    echo json_encode(['error' => 'Akses ditolak.']);
    exit;
}

$now = time();
$slot = qr_slot($now);
$token = qr_token_for_slot($slot);
$expiresIn = 30 - ($now % 30);
$url = base_url_absolute('anggota/absen.php?token=' . $token);

echo json_encode([
    'slot' => $slot,
    'token' => $token,
    'url' => $url,
    'expires_in' => $expiresIn,
    'server_time' => $now,
]);
