<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Konsultasi';
$waPr = preg_replace('/\D/', '', setting('wa_pr', ''));
$waEvent = preg_replace('/\D/', '', setting('wa_event', setting('wa_pr', '')));
$waResearch = preg_replace('/\D/', '', setting('wa_research', ''));
$gmail = setting('gmail', 'gisbei.upiyptk@gmail.com');
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Konsultasi</h1>
    <p>Pilih topik konsultasi yang sesuai agar Anda terhubung dengan divisi yang tepat.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="grid">
      <div class="card">
        <div class="card-icon">&#128172;</div>
        <h3>Pembukaan Rekening (OA)</h3>
        <p>Kendala pendaftaran iKISI, akun ditolak, atau verifikasi data.</p>
        <?php if ($waPr !== ''): ?>
          <p class="mt-16"><a class="btn" href="https://wa.me/<?= e($waPr) ?>?text=<?= rawurlencode('Halo PR GISBEI, saya butuh bantuan pembukaan rekening iKISI.') ?>" target="_blank" rel="noopener">WhatsApp PR</a></p>
        <?php endif; ?>
      </div>
      <div class="card">
        <div class="card-icon">&#128197;</div>
        <h3>Kegiatan &amp; Event</h3>
        <p>Informasi seminar, workshop, dan kolaborasi kegiatan.</p>
        <?php if ($waEvent !== ''): ?>
          <p class="mt-16"><a class="btn" href="https://wa.me/<?= e($waEvent) ?>?text=<?= rawurlencode('Halo PR GISBEI, saya ingin bertanya tentang kegiatan/event.') ?>" target="_blank" rel="noopener">WhatsApp PR</a></p>
        <?php endif; ?>
      </div>
      <div class="card">
        <div class="card-icon">&#128202;</div>
        <h3>Riset &amp; Laporan Tahunan</h3>
        <p>Konsultasi laporan tahunan, analisis sektor, dan data emiten.</p>
        <?php if ($waResearch !== ''): ?>
          <p class="mt-16"><a class="btn" href="https://wa.me/<?= e($waResearch) ?>?text=<?= rawurlencode('Halo Divisi Research GISBEI, saya ingin konsultasi riset/laporan tahunan.') ?>" target="_blank" rel="noopener">WhatsApp Research</a></p>
        <?php endif; ?>
      </div>
      <div class="card">
        <div class="card-icon">&#9993;</div>
        <h3>Kolaborasi &amp; Lain-lain</h3>
        <p>Kolaborasi antar-galeri, media, atau keperluan resmi lainnya.</p>
        <p class="mt-16"><a class="btn btn-outline" href="mailto:<?= e($gmail) ?>">Kirim Email</a></p>
      </div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
