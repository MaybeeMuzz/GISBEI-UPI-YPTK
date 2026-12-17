<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Edukasi';
$tipe = $_GET['tipe'] ?? '';
$allowed = ['pdf', 'video', 'artikel'];
if ($tipe !== '' && in_array($tipe, $allowed, true)) {
    $stmt = $pdo->prepare('SELECT * FROM edukasi WHERE tipe_konten = ? ORDER BY created_at DESC, id DESC');
    $stmt->execute([$tipe]);
    $items = $stmt->fetchAll();
} else {
    $tipe = '';
    $items = $pdo->query('SELECT * FROM edukasi ORDER BY created_at DESC, id DESC')->fetchAll();
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Edukasi Pasar Modal Syariah</h1>
    <p>Artikel, video, dan materi PDF untuk memahami investasi syariah.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="filter-bar">
      <a class="btn btn-sm <?= $tipe === '' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('edukasi.php') ?>">Semua</a>
      <a class="btn btn-sm <?= $tipe === 'artikel' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('edukasi.php?tipe=artikel') ?>">Artikel</a>
      <a class="btn btn-sm <?= $tipe === 'video' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('edukasi.php?tipe=video') ?>">Video</a>
      <a class="btn btn-sm <?= $tipe === 'pdf' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('edukasi.php?tipe=pdf') ?>">PDF</a>
    </div>
    <?php if (!$items): ?>
      <div class="empty">Belum ada materi edukasi.</div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($items as $item): ?>
          <div class="card">
            <div class="card-icon"><?= $item['tipe_konten'] === 'video' ? '&#127909;' : ($item['tipe_konten'] === 'pdf' ? '&#128196;' : '&#128218;') ?></div>
            <div class="card-meta"><?= e(ucfirst($item['tipe_konten'])) ?><?= $item['kategori'] ? ' &bull; ' . e($item['kategori']) : '' ?></div>
            <h3><?= e($item['judul']) ?></h3>
            <p><?= e($item['isi_singkat']) ?></p>
            <p class="mt-16">
              <?php if ($item['tipe_konten'] === 'pdf' && $item['file_url']): ?>
                <a class="btn btn-sm" href="<?= e(url($item['file_url'])) ?>" target="_blank" rel="noopener">Unduh PDF</a>
              <?php elseif ($item['tipe_konten'] === 'video' && $item['video_url']): ?>
                <a class="btn btn-sm" href="<?= e($item['video_url']) ?>" target="_blank" rel="noopener">Tonton Video</a>
              <?php endif; ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
