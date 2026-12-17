<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$user = current_user();
$pageTitle = 'Dashboard';

$isAnggota = $user['role'] === 'anggota';

if ($isAnggota) {
    $st = $pdo->prepare('SELECT COUNT(*) FROM laporan_kegiatan WHERE user_id = ?');
    $st->execute([$user['id']]);
    $myLaporan = (int) $st->fetchColumn();

    $st = $pdo->prepare('SELECT COUNT(*) FROM absensi WHERE user_id = ? AND MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())');
    $st->execute([$user['id']]);
    $myAbsen = (int) $st->fetchColumn();
} else {
    $pendingUsers = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn();
    $totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $totalKegiatan = (int) $pdo->query('SELECT COUNT(*) FROM kegiatan')->fetchColumn();
    $totalEdukasi = (int) $pdo->query('SELECT COUNT(*) FROM edukasi')->fetchColumn();
    $totalEmiten = (int) $pdo->query('SELECT COUNT(*) FROM emiten')->fetchColumn();
    $hadirHariIni = (int) $pdo->query('SELECT COUNT(*) FROM absensi WHERE tanggal = CURDATE()')->fetchColumn();
    $pendingLaporan = (int) $pdo->query("SELECT COUNT(*) FROM laporan_kegiatan WHERE status_review = 'diajukan'")->fetchColumn();
}

include __DIR__ . '/includes/header.php';
?>
<?php if ($isAnggota): ?>
  <div class="dash-cards">
    <div class="stat-card"><div class="num"><?= $myLaporan ?></div><div class="lbl">Laporan Kegiatan Saya</div></div>
    <div class="stat-card"><div class="num"><?= $myAbsen ?></div><div class="lbl">Kehadiran Bulan Ini</div></div>
  </div>
  <div class="grid-2">
    <div class="card">
      <h3>Laporan Kegiatan</h3>
      <p>Unggah laporan kegiatan dengan beberapa foto. Teks akan dirapikan otomatis oleh AI, lalu dapat dicetak ke PDF.</p>
      <p class="mt-16"><a class="btn" href="<?= url('anggota/laporan.php') ?>">Kelola Laporan Saya</a></p>
    </div>
    <div class="card">
      <h3>Absensi QR</h3>
      <p>Pindai QR yang ditampilkan di layar galeri untuk mencatat kehadiran. Token QR berganti setiap 30 detik.</p>
      <p class="mt-16"><a class="btn btn-outline" href="<?= url('anggota/absen.php') ?>">Buka Halaman Absensi</a></p>
    </div>
  </div>
  <div class="card mt-24">
    <p class="muted">Akun Anda berstatus <strong>Aktif</strong>. Bila ada kendala, hubungi pengurus melalui menu Kontak di website.</p>
  </div>
<?php else: ?>
  <div class="dash-cards">
    <?php if (can('manage_pengguna', $user)): ?>
      <div class="stat-card"><div class="num"><?= $pendingUsers ?></div><div class="lbl">Menunggu Persetujuan</div></div>
      <div class="stat-card"><div class="num"><?= $totalUsers ?></div><div class="lbl">Total Pengguna</div></div>
    <?php endif; ?>
    <?php if (can('manage_kegiatan', $user)): ?>
      <div class="stat-card"><div class="num"><?= $totalKegiatan ?></div><div class="lbl">Kegiatan</div></div>
    <?php endif; ?>
    <?php if (can('manage_edukasi', $user)): ?>
      <div class="stat-card"><div class="num"><?= $totalEdukasi ?></div><div class="lbl">Materi Edukasi</div></div>
    <?php endif; ?>
    <?php if (can('manage_emiten', $user)): ?>
      <div class="stat-card"><div class="num"><?= $totalEmiten ?></div><div class="lbl">Data Emiten</div></div>
    <?php endif; ?>
    <?php if (can('view_absensi', $user)): ?>
      <div class="stat-card"><div class="num"><?= $hadirHariIni ?></div><div class="lbl">Hadir Hari Ini</div></div>
    <?php endif; ?>
    <?php if (can('view_laporan', $user)): ?>
      <div class="stat-card"><div class="num"><?= $pendingLaporan ?></div><div class="lbl">Laporan Diajukan</div></div>
    <?php endif; ?>
  </div>

  <div class="grid-2">
    <?php if (can('manage_pengguna', $user)): ?>
    <div class="card">
      <h3>Kelola Anggota</h3>
      <p>Setujui atau tolak pendaftaran anggota baru, serta atur peran dan divisi.</p>
      <p class="mt-16"><a class="btn" href="<?= url('admin/pengguna.php') ?>">Buka Kelola Anggota</a></p>
    </div>
    <?php endif; ?>
    <?php if (can('show_qr', $user)): ?>
    <div class="card">
      <h3>Layar QR Absensi</h3>
      <p>Buka halaman ini di komputer galeri. QR berganti otomatis setiap 30 detik.</p>
      <p class="mt-16"><a class="btn" href="<?= url('admin/qr_display.php') ?>">Buka Layar QR</a></p>
    </div>
    <?php endif; ?>
    <?php if (can('view_laporan', $user)): ?>
    <div class="card">
      <h3>Review Laporan Kegiatan</h3>
      <p>Tinjau laporan anggota, setujui atau minta revisi, lalu cetak ke PDF.</p>
      <p class="mt-16"><a class="btn" href="<?= url('admin/laporan.php') ?>">Buka Review Laporan</a></p>
    </div>
    <?php endif; ?>
    <?php if (can('manage_settings', $user)): ?>
    <div class="card">
      <h3>Pengaturan Situs</h3>
      <p>Ubah kode referral OA, kontak WhatsApp, media sosial, dan API key Groq.</p>
      <p class="mt-16"><a class="btn" href="<?= url('admin/pengaturan.php') ?>">Buka Pengaturan</a></p>
    </div>
    <?php endif; ?>
  </div>

  <div class="card mt-24">
    <h3>Peran Anda</h3>
    <p><strong><?= e(role_label($user['role'])) ?></strong><?= $user['divisi'] ? ' &middot; Divisi ' . e($user['divisi']) : '' ?>. Menu di samping hanya menampilkan fitur yang sesuai dengan hak akses Anda.</p>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
