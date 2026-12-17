<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/config.php';
}
$pageTitle = $pageTitle ?? 'Beranda';
$current = basename($_SERVER['PHP_SELF'] ?? '');
$user = current_user();
$settingsInd = setting('instagram', '#');
$navItems = [
    'index.php' => 'Beranda',
    'kegiatan.php' => 'Kegiatan',
    'edukasi.php' => 'Edukasi',
    'market-outlook.php' => 'Market Outlook',
    'panduan-oa.php' => 'Panduan OA',
    'emiten.php' => 'Data Emiten',
    'konsultasi.php' => 'Konsultasi',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> - GISBEI UPI YPTK Padang</title>
  <meta name="description" content="Portal resmi Galeri Investasi Syariah Bursa Efek Indonesia (GISBEI) Universitas Putra Indonesia YPTK Padang. Edukasi pasar modal syariah dan panduan pembukaan rekening efek iKISI Sekuritas.">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a href="<?= url('index.php') ?>" class="brand">
        <img src="<?= url('assets/images/logo.jpg') ?>" alt="Logo GISBEI" class="brand-logo">
        <span>GISBEI UPI YPTK Padang</span>
      </a>
      <button class="nav-toggle" aria-label="Buka menu" aria-expanded="false">&#9776;</button>
      <nav class="nav">
        <?php foreach ($navItems as $file => $label): ?>
          <a href="<?= url($file) ?>" class="<?= $current === $file ? 'active' : '' ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <?php if ($user): ?>
          <a href="<?= url('admin/index.php') ?>" class="nav-cta">Dashboard</a>
          <a href="<?= url('logout.php') ?>">Keluar</a>
        <?php else: ?>
          <a href="<?= url('login.php') ?>">Masuk</a>
          <a href="<?= url('daftar.php') ?>" class="nav-cta">Daftar Anggota</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <?php $flashes = get_flashes(); ?>
  <?php if (!empty($flashes)): ?>
    <div class="container" style="padding-top:16px;">
      <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
