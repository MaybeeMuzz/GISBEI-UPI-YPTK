<?php
/**
 * Konfigurasi Aplikasi - Portal Web Terpadu GISBEI UPI YPTK Padang
 * Stack: PHP + MySQL (InfinityFree)
 *
 * PENTING: Isi kredensial database dari Control Panel InfinityFree
 * (MySQL Databases -> Manage). Jangan bagikan file ini ke publik.
 */

// ====== KONFIGURASI DATABASE ======
define('DB_HOST', getenv('GISBEI_DB_HOST') !== false ? getenv('GISBEI_DB_HOST') : 'sqlXXX.infinityfree.com'); // ganti sesuai host MySQL InfinityFree
define('DB_NAME', getenv('GISBEI_DB_NAME') !== false ? getenv('GISBEI_DB_NAME') : 'if0_00000000_gisbei');       // ganti nama database
define('DB_USER', getenv('GISBEI_DB_USER') !== false ? getenv('GISBEI_DB_USER') : 'if0_00000000');              // ganti username database
define('DB_PASS', getenv('GISBEI_DB_PASS') !== false ? getenv('GISBEI_DB_PASS') : 'GANTI_PASSWORD_DB');         // ganti password database

// ====== KONFIGURASI SITUS ======
// Kosongkan jika website berada di root domain. Isi "/namafolder" bila di subfolder.
define('BASE_URL', '');
define('SITE_NAME', 'GISBEI UPI YPTK Padang');
define('TIMEZONE', 'Asia/Jakarta'); // WIB

// ====== TAMPILAN ERROR ======
// Set false saat website sudah online agar pesan error tidak tampil ke publik.
define('DEBUG_MODE', false);

date_default_timezone_set(TIMEZONE);

if (DEBUG_MODE) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

if (session_status() === PHP_SESSION_NONE) {
    session_name('gisbei_session');
    session_start();
}

// ====== KONEKSI DATABASE (PDO) ======
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Koneksi Database Gagal</title>'
        . '<style>body{font-family:system-ui,sans-serif;background:#FCF0E0;color:#5D0C14;padding:48px;line-height:1.6}'
        . 'code{background:#5D0C14;color:#FCF0E0;padding:2px 6px;border-radius:4px}</style></head><body>'
        . '<h1>Koneksi Database Gagal</h1>'
        . '<p>Periksa kredensial database di <code>includes/config.php</code>. '
        . 'Pastikan database sudah dibuat di Control Panel InfinityFree dan file <code>install.sql</code> sudah diimpor.</p>';
    if (DEBUG_MODE) {
        echo '<p><small>' . htmlspecialchars($e->getMessage()) . '</small></p>';
    }
    echo '</body></html>';
    exit;
}

require_once __DIR__ . '/functions.php';
