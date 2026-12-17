<?php
require_once __DIR__ . '/includes/config.php';
$user = require_login();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$st = $pdo->prepare(
    'SELECT l.*, u.nama_lengkap, u.divisi
     FROM laporan_kegiatan l
     LEFT JOIN users u ON u.id = l.user_id
     WHERE l.id = ?'
);
$st->execute([$id]);
$lap = $st->fetch();

if (!$lap) {
    http_response_code(404);
    die('Laporan tidak ditemukan.');
}
$isOwner = ((int) $lap['user_id'] === (int) $user['id']);
if (!$isOwner && !can('view_laporan', $user)) {
    http_response_code(403);
    die('Akses ditolak.');
}

$sp = $pdo->prepare('SELECT * FROM laporan_foto WHERE laporan_id = ?');
$sp->execute([$id]);
$photos = $sp->fetchAll();
$tanggalCetak = date('d-m-Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan Kegiatan - <?= e($lap['judul']) ?></title>
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<div class="container" style="padding:22px 0;max-width:860px;">
  <div class="no-print" style="margin-bottom:16px;display:flex;gap:8px;flex-wrap:wrap;">
    <button class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
    <a class="btn btn-ghost" href="<?= url($isOwner ? 'anggota/laporan.php' : 'admin/laporan.php') ?>">Tutup</a>
  </div>

  <div class="print-header" style="text-align:center;border-bottom:3px solid #5D0C14;padding-bottom:14px;margin-bottom:22px;">
    <img src="<?= url('assets/images/logo.jpg') ?>" alt="Logo GISBEI" style="width:70px;margin:0 auto 8px;border-radius:50%;">
    <div style="font-weight:700;color:#5D0C14;font-size:1.05rem;">GALERI INVESTASI SYARIAH BURSA EFEK INDONESIA</div>
    <div style="font-weight:700;color:#5D0C14;">UNIVERSITAS PUTRA INDONESIA "YPTK" PADANG</div>
    <div style="font-size:.84rem;color:#6d5550;">Mitra Sekuritas: iKISI Sekuritas</div>
    <h1 style="margin:14px 0 4px;font-size:1.35rem;">LAPORAN KEGIATAN</h1>
    <div style="color:#6d5550;font-size:.88rem;"><?= e($lap['judul']) ?></div>
  </div>

  <table style="margin-bottom:18px;">
    <tbody>
      <tr><th style="width:32%;">Judul Kegiatan</th><td><?= e($lap['judul']) ?></td></tr>
      <tr><th>Waktu Kegiatan</th><td><?= e($lap['waktu_kegiatan'] ? date('d-m-Y H:i', strtotime($lap['waktu_kegiatan'])) . ' WIB' : '-') ?></td></tr>
      <tr><th>Pelapor</th><td><?= e($lap['nama_lengkap'] ?: '-') ?><?= $lap['divisi'] ? ' (' . e($lap['divisi']) . ')' : '' ?></td></tr>
      <tr><th>Status Review</th><td><?= e(ucfirst($lap['status_review'])) ?></td></tr>
    </tbody>
  </table>

  <h3>Uraian Kegiatan</h3>
  <div style="background:#fff;border:1px solid #e3d2bd;border-radius:10px;padding:18px;line-height:1.7;">
    <?= nl2br(e($lap['hasil_ai'] ?: $lap['deskripsi_mentah'])) ?>
  </div>

  <?php if ($photos): ?>
    <h3 class="mt-24">Dokumentasi Kegiatan</h3>
    <div class="photo-grid">
      <?php foreach ($photos as $p): ?>
        <img src="<?= e(url($p['file_path'])) ?>" alt="Dokumentasi kegiatan">
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div style="display:flex;justify-content:flex-end;margin-top:44px;">
    <div style="text-align:center;min-width:220px;">
      <div>Padang, <?= e($tanggalCetak) ?></div>
      <div style="margin-top:6px;">Pelapor,</div>
      <div style="height:70px;"></div>
      <div style="font-weight:700;border-top:1px solid #333;padding-top:4px;"><?= e($lap['nama_lengkap'] ?: '________________') ?></div>
    </div>
  </div>

  <p style="margin-top:30px;font-size:.8rem;color:#6d5550;text-align:center;">
    Dokumen ini dibuat melalui Portal Web GISBEI UPI YPTK Padang.
  </p>
</div>
</body>
</html>
