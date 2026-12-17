<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_active();
$pageTitle = 'Absensi QR';

$token = trim($_GET['token'] ?? $_POST['token'] ?? '');
$message = '';
$type = 'info';
$recorded = false;
$todayRecord = null;

if ($token !== '' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (!qr_validate_token($token)) {
        $message = 'Token QR tidak valid atau sudah kedaluwarsa. Pindai ulang QR terbaru di layar galeri.';
        $type = 'error';
    } else {
        $tanggal = date('Y-m-d');
        $jam = date('H:i:s');
        $cek = $pdo->prepare('SELECT * FROM absensi WHERE user_id = ? AND tanggal = ?');
        $cek->execute([$user['id'], $tanggal]);
        $existing = $cek->fetch();
        if ($existing) {
            $message = 'Anda sudah tercatat hadir hari ini.';
            $type = 'info';
            $todayRecord = $existing;
        } else {
            $stmt = $pdo->prepare('INSERT INTO absensi (user_id, tanggal, jam_masuk, token_used, status) VALUES (?,?,?,?, "Hadir")');
            $stmt->execute([$user['id'], $tanggal, $jam, $token]);
            $message = 'Kehadiran berhasil dicatat. Terima kasih.';
            $type = 'success';
            $recorded = true;
            $todayRecord = ['tanggal' => $tanggal, 'jam_masuk' => $jam];
        }
    }
} elseif ($token === '') {
    // Tampilkan status kehadiran hari ini saja.
    $cek = $pdo->prepare('SELECT * FROM absensi WHERE user_id = ? AND tanggal = ?');
    $cek->execute([$user['id'], date('Y-m-d')]);
    $todayRecord = $cek->fetch() ?: null;
}

include __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Absensi QR</h1>
    <p>Catat kehadiran kegiatan galeri dengan memindai QR di layar komputer galeri.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:640px;">
    <?php if ($message !== ''): ?>
      <div class="alert alert-<?= e($type) ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($todayRecord): ?>
      <div class="card">
        <h3>Kehadiran Hari Ini</h3>
        <p>Status: <span class="tag tag-active">Hadir</span></p>
        <p>Tanggal: <strong><?= e(format_tanggal($todayRecord['tanggal'])) ?></strong></p>
        <p>Jam masuk: <strong><?= e(substr($todayRecord['jam_masuk'], 0, 5)) ?> WIB</strong></p>
      </div>
    <?php elseif ($message === ''): ?>
      <div class="card">
        <h3>Belum Ada Data Absensi</h3>
        <p>Pindai QR yang ditampilkan di layar galeri untuk mencatat kehadiran. Token QR berlaku 30 detik dan berganti otomatis.</p>
        <p class="hint mt-16">Jika Anda belum masuk, silakan masuk terlebih dahulu melalui halaman <a href="<?= url('login.php') ?>">Masuk</a>.</p>
      </div>
    <?php endif; ?>

    <p class="mt-24"><a class="btn btn-outline" href="<?= url('admin/index.php') ?>">&larr; Kembali ke Dashboard</a></p>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
