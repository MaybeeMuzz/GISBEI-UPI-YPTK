<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('manage_panduan');
$pageTitle = 'Panduan OA';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $text = trim($_POST['panduan_oa'] ?? '');
    set_setting('panduan_oa', $text);
    flash('Teks Panduan OA diperbarui.');
    redirect('admin/panduan.php');
}

$referral = setting('referral_code', 'BQ37586');
$panduan = setting('panduan_oa', '');
include __DIR__ . '/includes/header.php';
?>
<div class="form-card" style="max-width:820px;">
  <h3>Edit Pengantar Panduan OA</h3>
  <p class="muted">Teks ini tampil di halaman <a href="<?= url('panduan-oa.php') ?>" target="_blank">Panduan OA</a>. Gunakan penanda <code>{{KODE_REFERRAL}}</code> untuk menampilkan kode referral secara otomatis (saat ini: <strong><?= e($referral) ?></strong>).</p>
  <form method="post">
    <?= csrf_field() ?>
    <textarea name="panduan_oa" rows="8"><?= e($panduan) ?></textarea>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
  </form>
  <p class="hint mt-16">Langkah-langkah detail pembukaan akun sudah tersedia otomatis di halaman Panduan OA. Kode referral &amp; kode event diubah oleh Super Admin melalui menu Pengaturan.</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
