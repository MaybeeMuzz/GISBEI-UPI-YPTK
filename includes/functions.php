<?php
/**
 * Fungsi inti aplikasi GISBEI UPI YPTK Padang.
 */

// ====== HELPER UMUM ======
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
}

function get_flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function base_url_absolute(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . url($path);
}

function format_tanggal($date, string $format = 'd M Y'): string
{
    if (!$date) return '-';
    $ts = strtotime($date);
    if (!$ts) return (string) $date;
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

// ====== SETTINGS (tabel settings) ======
function load_settings(bool $refresh = false): array
{
    static $settings = null;
    if ($settings === null || $refresh) {
        global $pdo;
        $settings = [];
        try {
            foreach ($pdo->query('SELECT setting_key, setting_value FROM settings') as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            $settings = [];
        }
    }
    return $settings;
}

function setting(string $key, string $default = ''): string
{
    $settings = load_settings();
    return isset($settings[$key]) && $settings[$key] !== '' ? $settings[$key] : $default;
}

function set_setting(string $key, string $value): void
{
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    $stmt->execute([$key, $value]);
    load_settings(true);
}

// ====== CSRF ======
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(419);
        die('Sesi tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// ====== AUTH ======
function current_user(): ?array
{
    static $user = null;
    static $loaded = false;
    if ($loaded) return $user;
    $loaded = true;

    if (empty($_SESSION['user_id'])) {
        return null;
    }
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch();
    if (!$row || $row['status'] !== 'active') {
        // Akun belum aktif / ditolak / dihapus: jangan izinkan sesi.
        if ($row && $row['status'] !== 'active') {
            $_SESSION['pending_notice'] = $row['status'];
        }
        unset($_SESSION['user_id']);
        return null;
    }
    $user = $row;
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        $next = $_SERVER['REQUEST_URI'] ?? '';
        $_SESSION['redirect_after_login'] = $next;
        flash('Silakan masuk terlebih dahulu.', 'info');
        redirect('login.php');
    }
    return $user;
}

function require_active(): array
{
    return require_login();
}

// ====== HAK AKSES (RBAC) ======
/**
 * Daftar kemampuan dan pemiliknya.
 * role: anggota | admin_divisi | direktur | super_admin
 * divisi: PR | HR | CM | Research | Market Analyst
 */
function capability_map(): array
{
    return [
        'manage_pengguna'  => ['super_admin', 'direktur', 'admin:HR'],
        'manage_kegiatan'  => ['super_admin', 'admin:PR', 'admin:CM'],
        'manage_edukasi'   => ['super_admin', 'admin:CM', 'admin:Market Analyst'],
        'manage_outlook'   => ['super_admin', 'admin:Market Analyst'],
        'manage_emiten'    => ['super_admin', 'admin:Research'],
        'manage_panduan'   => ['super_admin', 'admin:PR'],
        'manage_settings'  => ['super_admin'],
        'view_absensi'     => ['super_admin', 'direktur', 'admin:HR'],
        'show_qr'          => ['super_admin', 'admin:HR'],
        'review_laporan'   => ['super_admin', 'admin:HR'],
        'view_laporan'     => ['super_admin', 'direktur', 'admin:HR'],
        'view_all'         => ['super_admin', 'direktur'],
    ];
}

function can(string $capability, ?array $user = null): bool
{
    $user = $user ?? current_user();
    if (!$user) return false;
    $map = capability_map();
    $allowed = $map[$capability] ?? [];
    if (in_array($user['role'], $allowed, true)) return true;
    if ($user['role'] === 'admin_divisi' && !empty($user['divisi'])) {
        if (in_array('admin:' . $user['divisi'], $allowed, true)) return true;
    }
    // Direktur boleh melihat (read) modul yang punya view_all, tapi tidak mengubah.
    return false;
}

function require_capability(string $capability): array
{
    $user = require_active();
    if (!can($capability, $user)) {
        http_response_code(403);
        $pageTitle = 'Akses Ditolak';
        include __DIR__ . '/header.php';
        echo '<section class="section"><div class="container"><div class="alert alert-error">'
            . '<strong>Akses ditolak.</strong> Anda tidak memiliki hak untuk membuka halaman ini.'
            . '</div><p><a class="btn btn-primary" href="' . url('admin/index.php') . '">Kembali ke Dashboard</a></p>'
            . '</div></section>';
        include __DIR__ . '/footer.php';
        exit;
    }
    return $user;
}

function role_label(string $role): string
{
    return [
        'anggota' => 'Anggota Galeri',
        'admin_divisi' => 'Admin Divisi',
        'direktur' => 'Direktur / Ketua',
        'super_admin' => 'Super Admin',
    ][$role] ?? $role;
}

// ====== TOKEN QR ABSENSI 30 DETIK ======
function qr_secret(): string
{
    return setting('qr_secret', 'gisbei-default-secret-change-me');
}

function qr_slot(?int $time = null): int
{
    return (int) floor(($time ?? time()) / 30);
}

function qr_token_for_slot(int $slot): string
{
    return hash_hmac('sha256', 'absensi-' . $slot, qr_secret());
}

function qr_current_token(): string
{
    return qr_token_for_slot(qr_slot());
}

function qr_validate_token(string $token): bool
{
    $now = qr_slot();
    // Terima jendela saat ini dan 1 jendela sebelumnya (toleransi jeda jaringan).
    foreach ([$now, $now - 1] as $slot) {
        if (hash_equals(qr_token_for_slot($slot), $token)) {
            return true;
        }
    }
    return false;
}

// ====== UPLOAD GAMBAR ======
/**
 * Simpan file gambar ke folder uploads. Mengembalikan path relatif dari root situs.
 * Mengembalikan null jika tidak ada file atau gagal.
 */
function upload_image(array $file, string $subfolder = 'kegiatan', int $maxBytes = 2 * 1024 * 1024): ?string
{
    if (empty($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > $maxBytes) {
        return null;
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info) {
        return null;
    }
    $allowed = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp',
        IMAGETYPE_GIF  => 'gif',
    ];
    if (!isset($allowed[$info[2]])) {
        return null;
    }
    $ext = $allowed[$info[2]];
    $subfolder = preg_replace('/[^a-zA-Z0-9_-]/', '', $subfolder) ?: 'umum';
    $dir = dirname(__DIR__) . '/uploads/' . $subfolder;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $name = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }
    return 'uploads/' . $subfolder . '/' . $name;
}

// ====== UPLOAD BERKAS (GAMBAR / PDF untuk Edukasi) ======
function upload_berkas(array $file, string $subfolder = 'edukasi', int $maxBytes = 5 * 1024 * 1024): ?string
{
    if (empty($file['tmp_name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > $maxBytes) {
        return null;
    }
    $subfolder = preg_replace('/[^a-zA-Z0-9_-]/', '', $subfolder) ?: 'umum';
    $info = @getimagesize($file['tmp_name']);
    $ext = '';
    if ($info) {
        $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'];
        $ext = $allowed[$info[2]] ?? '';
    } else {
        $origName = strtolower($file['name'] ?? '');
        if (preg_match('/\.pdf$/', $origName)) {
            $ext = 'pdf';
        }
    }
    if ($ext === '') {
        return null;
    }
    $dir = dirname(__DIR__) . '/uploads/' . $subfolder;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $name = date('Ymd_His') . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }
    return 'uploads/' . $subfolder . '/' . $name;
}

// ====== GROQ API (PERAPI TEKS LAPORAN) ======
function groq_tidy_report(string $judul, string $waktu, string $deskripsi): array
{
    $apiKey = setting('groq_api_key', '');
    $model  = setting('groq_model', 'llama-3.3-70b-versatile');

    if ($apiKey === '') {
        return ['ok' => false, 'text' => $deskripsi, 'message' => 'API key Groq belum diatur. Teks mentah disimpan tanpa perapian AI.'];
    }

    $system = 'Anda adalah asisten penyusun laporan kegiatan organisasi mahasiswa Galeri Investasi Syariah '
        . 'Bursa Efek Indonesia (GISBEI). Tulis ulang deskripsi kegiatan menjadi laporan formal-akademis '
        . 'berbahasa Indonesia yang rapi, lugas, dan profesional. Gunakan 2-4 paragraf singkat, tanpa '
        . 'heading markdown, tanpa bullet berlebihan, dan jangan menambah fakta yang tidak diberikan.';

    $userPrompt = "Judul kegiatan: {$judul}\nWaktu kegiatan: {$waktu}\n\nDeskripsi mentah:\n{$deskripsi}";

    $payload = [
        'model' => $model,
        'messages' => [
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $userPrompt],
        ],
        'temperature' => 0.4,
        'max_tokens' => 900,
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 60,
    ]);
    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        return ['ok' => false, 'text' => $deskripsi, 'message' => 'Gagal menghubungi Groq API: ' . $curlErr];
    }

    $data = json_decode($response, true);
    $text = $data['choices'][0]['message']['content'] ?? '';
    if ($httpCode >= 400 || trim($text) === '') {
        $err = $data['error']['message'] ?? ('HTTP ' . $httpCode);
        return ['ok' => false, 'text' => $deskripsi, 'message' => 'Groq API menolak permintaan: ' . $err];
    }

    return ['ok' => true, 'text' => trim($text), 'message' => 'Teks berhasil dirapikan dengan AI.'];
}

// ====== ROLE/DIVISI UNTUK FORM ======
function daftar_divisi(): array
{
    return ['PR', 'HR', 'CM', 'Research', 'Market Analyst'];
}

function daftar_role(): array
{
    return ['anggota', 'admin_divisi', 'direktur', 'super_admin'];
}
