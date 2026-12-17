<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../../includes/config.php';
}
$user = require_login();
$pageTitle = $pageTitle ?? 'Dashboard';
$current = basename($_SERVER['PHP_SELF'] ?? '');
$isAnggotaOnly = ($user['role'] === 'anggota');

$menu = [];
$menu[] = ['index.php', 'Dashboard', '&#127968;'];

if ($isAnggotaOnly) {
    $menu[] = ['../anggota/laporan.php', 'Laporan Saya', '&#128221;'];
    $menu[] = ['../anggota/absen.php', 'Absensi QR', '&#128241;'];
}

if (can('manage_pengguna', $user)) $menu[] = ['pengguna.php', 'Kelola Anggota', '&#128101;'];
if (can('manage_kegiatan', $user)) $menu[] = ['kegiatan.php', 'Kegiatan / Event', '&#128197;'];
if (can('manage_edukasi', $user)) $menu[] = ['edukasi.php', 'Edukasi', '&#128218;'];
if (can('manage_outlook', $user)) $menu[] = ['outlook.php', 'Market Outlook', '&#128200;'];
if (can('manage_emiten', $user)) $menu[] = ['emiten.php', 'Data Emiten', '&#127970;'];
if (can('manage_panduan', $user)) $menu[] = ['panduan.php', 'Panduan OA', '&#128196;'];

$operasional = [];
if (can('show_qr', $user)) $operasional[] = ['qr_display.php', 'Layar QR Absensi', '&#128247;'];
if (can('view_absensi', $user)) $operasional[] = ['absensi.php', 'Rekap Kehadiran', '&#128466;'];
if (can('view_laporan', $user)) $operasional[] = ['laporan.php', 'Review Laporan', '&#128203;'];
if (can('manage_settings', $user)) $operasional[] = ['pengaturan.php', 'Pengaturan', '&#9881;'];

if (!$isAnggotaOnly && $operasional) {
    $menu = array_merge($menu, $operasional);
}

// Untuk anggota non-admin, sediakan tautan kembali ke situs.
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> - Dashboard GISBEI</title>
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<div class="dash-shell">
  <aside class="dash-sidebar no-print">
    <a class="side-brand" href="<?= url('index.php') ?>">
      <img src="<?= url('assets/images/logo.jpg') ?>" alt="Logo GISBEI" class="brand-logo" style="width:34px;height:34px;">
      <span>GISBEI Admin</span>
    </a>
    <span class="side-label">Menu</span>
    <?php foreach ($menu as $m): ?>
      <a href="<?= url($m[0]) ?>" class="<?= $current === basename($m[0]) ? 'active' : '' ?>"><?= $m[2] ?> <?= e($m[1]) ?></a>
    <?php endforeach; ?>
    <span class="side-label">Situs</span>
    <a href="<?= url('index.php') ?>">&#127760; Lihat Website</a>
    <a href="<?= url('logout.php') ?>">&#128682; Keluar</a>
  </aside>
  <main class="dash-main">
    <div class="dash-topbar no-print">
      <h1><?= e($pageTitle) ?></h1>
      <div class="dash-user">
        <strong><?= e($user['nama_lengkap']) ?></strong><br>
        <?= e(role_label($user['role'])) ?><?= $user['divisi'] ? ' &middot; ' . e($user['divisi']) : '' ?>
      </div>
    </div>
    <?php $flashes = get_flashes(); ?>
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?= e($f['type']) ?> no-print"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
