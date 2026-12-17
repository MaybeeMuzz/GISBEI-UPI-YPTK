<?php
require_once __DIR__ . '/includes/config.php';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM market_outlook WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        http_response_code(404);
        $pageTitle = 'Tidak Ditemukan';
        include __DIR__ . '/includes/header.php';
        echo '<section class="section"><div class="container"><div class="empty">Market Outlook tidak ditemukan.</div><p class="mt-24"><a class="btn btn-outline" href="' . url('market-outlook.php') . '">Kembali</a></p></div></section>';
        include __DIR__ . '/includes/footer.php';
        exit;
    }
    $pageTitle = $item['judul'];
    include __DIR__ . '/includes/header.php';
    ?>
    <section class="page-head">
      <div class="container">
        <h1><?= e($item['judul']) ?></h1>
        <p><?= e(format_tanggal($item['tanggal'])) ?></p>
      </div>
    </section>
    <section class="section">
      <div class="container">
        <div class="card" style="max-width:860px;">
          <p><strong>Ringkasan:</strong> <?= e($item['ringkasan']) ?></p>
          <hr style="border:0;border-top:1px solid var(--border);margin:18px 0;">
          <div><?= nl2br(e($item['isi_lengkap'])) ?></div>
        </div>
        <p class="mt-24"><a class="btn btn-outline" href="<?= url('market-outlook.php') ?>">&larr; Semua Market Outlook</a></p>
      </div>
    </section>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = 'Market Outlook';
$items = $pdo->query('SELECT * FROM market_outlook ORDER BY tanggal DESC, id DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Market Outlook Harian</h1>
    <p>Insight dan pandangan pasar modal dari Divisi Market Analyst GISBEI UPI YPTK Padang.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <?php if (!$items): ?>
      <div class="empty">Belum ada Market Outlook yang dipublikasikan.</div>
    <?php else: ?>
      <div class="grid">
        <?php foreach ($items as $o): ?>
          <div class="card">
            <div class="card-meta"><?= e(format_tanggal($o['tanggal'])) ?></div>
            <h3><?= e($o['judul']) ?></h3>
            <p><?= e($o['ringkasan']) ?></p>
            <p class="mt-16"><a class="btn btn-sm" href="<?= url('market-outlook.php?id=' . (int) $o['id']) ?>">Baca Lengkap</a></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
