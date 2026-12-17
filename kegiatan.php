<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Kegiatan';
$items = $pdo->query('SELECT * FROM kegiatan ORDER BY tanggal_event DESC, id DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Kegiatan &amp; Event</h1>
    <p>Agenda edukasi, seminar, dan workshop investasi syariah GISBEI UPI YPTK Padang.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php if (!$items): ?>
      <div class="empty">Belum ada kegiatan yang dipublikasikan.</div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($items as $k): ?>
          <div class="card">
            <?php if (!empty($k['banner_url'])): ?>
              <img class="banner-img" src="<?= e(url($k['banner_url'])) ?>" alt="<?= e($k['judul']) ?>">
            <?php endif; ?>
            <div class="card-meta"><?= e(format_tanggal($k['tanggal_event'])) ?><?= $k['lokasi'] ? ' &bull; ' . e($k['lokasi']) : '' ?></div>
            <h3><?= e($k['judul']) ?></h3>
            <p><?= nl2br(e($k['deskripsi'])) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
