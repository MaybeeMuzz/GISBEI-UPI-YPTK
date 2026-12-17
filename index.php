<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Beranda';

$outlooks = $pdo->query('SELECT * FROM market_outlook ORDER BY tanggal DESC, id DESC LIMIT 3')->fetchAll();
$kegiatans = $pdo->query('SELECT * FROM kegiatan ORDER BY tanggal_event DESC, id DESC LIMIT 3')->fetchAll();
$edukasis = $pdo->query('SELECT * FROM edukasi ORDER BY created_at DESC, id DESC LIMIT 3')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container">
    <span class="badge">Galeri Investasi Syariah Bursa Efek Indonesia</span>
    <h1>Investasi Syariah yang Terarah dan Terpercaya</h1>
    <p>Pusat informasi, edukasi pasar modal syariah, panduan pembukaan rekening efek iKISI Sekuritas, dan data emiten IDX untuk civitas akademika Universitas Putra Indonesia "YPTK" Padang.</p>
    <div class="hero-actions">
      <a href="<?= url('panduan-oa.php') ?>" class="btn">Panduan Buka Rekening OA</a>
      <a href="<?= url('edukasi.php') ?>" class="btn btn-outline" style="color:#FCF0E0;border-color:#FCF0E0;">Belajar Edukasi</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section-title">Layanan Utama</h2>
    <p class="section-sub">Akses cepat ke layanan dan informasi utama GISBEI UPI YPTK Padang.</p>
    <div class="grid">
      <div class="card">
        <div class="card-icon">&#128196;</div>
        <h3>Panduan OA iKISI</h3>
        <p>Langkah pembukaan rekening efek syariah melalui aplikasi iKISI Sekuritas, lengkap dengan kode referral dinamis.</p>
        <p class="mt-16"><a href="<?= url('panduan-oa.php') ?>" class="btn btn-sm">Buka Panduan</a></p>
      </div>
      <div class="card">
        <div class="card-icon">&#128200;</div>
        <h3>Market Outlook Harian</h3>
        <p>Ringkasan dan insight pasar modal dari Divisi Market Analyst sebagai bahan literasi investasi.</p>
        <p class="mt-16"><a href="<?= url('market-outlook.php') ?>" class="btn btn-sm">Lihat Outlook</a></p>
      </div>
      <div class="card">
        <div class="card-icon">&#128218;</div>
        <h3>Edukasi</h3>
        <p>Artikel, video, dan materi PDF tentang saham syariah, reksa dana syariah, dan pasar modal.</p>
        <p class="mt-16"><a href="<?= url('edukasi.php') ?>" class="btn btn-sm">Buka Edukasi</a></p>
      </div>
      <div class="card">
        <div class="card-icon">&#127970;</div>
        <h3>Katalog Emiten</h3>
        <p>Daftar kode dan nama emiten IDX per sektor, akses pembelian Laporan Tahunan via Lynk.id, dan konsultasi riset.</p>
        <p class="mt-16"><a href="<?= url('emiten.php') ?>" class="btn btn-sm">Lihat Emiten</a></p>
      </div>
    </div>
  </div>
</section>

<?php if ($outlooks): ?>
<section class="section section-soft">
  <div class="container">
    <h2 class="section-title">Market Outlook Terbaru</h2>
    <p class="section-sub">Pandangan pasar terkini dari Divisi Market Analyst.</p>
    <div class="grid">
      <?php foreach ($outlooks as $o): ?>
        <div class="card">
          <div class="card-meta"><?= e(format_tanggal($o['tanggal'])) ?></div>
          <h3><?= e($o['judul']) ?></h3>
          <p><?= e($o['ringkasan']) ?></p>
          <p class="mt-16"><a href="<?= url('market-outlook.php?id=' . (int) $o['id']) ?>" class="btn btn-sm btn-ghost">Baca Lengkap</a></p>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="mt-24"><a href="<?= url('market-outlook.php') ?>" class="btn btn-outline">Semua Market Outlook</a></p>
  </div>
</section>
<?php endif; ?>

<?php if ($kegiatans): ?>
<section class="section">
  <div class="container">
    <h2 class="section-title">Kegiatan Terdekat</h2>
    <p class="section-sub">Agenda seminar, workshop, dan kelas investasi syariah.</p>
    <div class="grid">
      <?php foreach ($kegiatans as $k): ?>
        <div class="card">
          <?php if (!empty($k['banner_url'])): ?>
            <img class="banner-img" src="<?= e(url($k['banner_url'])) ?>" alt="<?= e($k['judul']) ?>">
          <?php endif; ?>
          <div class="card-meta"><?= e(format_tanggal($k['tanggal_event'])) ?> &bull; <?= e($k['lokasi']) ?></div>
          <h3><?= e($k['judul']) ?></h3>
          <p><?= e($k['deskripsi']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="mt-24"><a href="<?= url('kegiatan.php') ?>" class="btn btn-outline">Semua Kegiatan</a></p>
  </div>
</section>
<?php endif; ?>

<section class="section section-soft">
  <div class="container">
    <div class="card" style="background:linear-gradient(135deg,#5D0C14,#9B3B3B);color:#FCF0E0;border:0;">
      <h2 style="color:#FCF0E0;">Siap Memulai Investasi Syariah?</h2>
      <p style="color:#f6e3d2;max-width:620px;">Ikuti panduan pembukaan rekening efek syariah melalui iKISI Sekuritas. Gunakan kode referral resmi GISBEI agar pendaftaran Anda tercatat melalui galeri kami.</p>
      <p class="mt-16"><a href="<?= url('panduan-oa.php') ?>" class="btn">Lihat Panduan OA</a></p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
