<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_active();
$pageTitle = 'Laporan Kegiatan Saya';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $cek = $pdo->prepare('SELECT * FROM laporan_kegiatan WHERE id = ? AND user_id = ?');
        $cek->execute([$id, $user['id']]);
        $lap = $cek->fetch();
        if ($lap && $lap['status_review'] === 'disetujui') {
            flash('Laporan yang sudah disetujui tidak dapat dihapus.', 'error');
        } elseif ($lap) {
            $pdo->prepare('DELETE FROM laporan_kegiatan WHERE id = ?')->execute([$id]);
            flash('Laporan dihapus.');
        }
    }
    redirect('anggota/laporan.php');
}

$stmt = $pdo->prepare('SELECT * FROM laporan_kegiatan WHERE user_id = ? ORDER BY created_at DESC, id DESC');
$stmt->execute([$user['id']]);
$items = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Laporan Kegiatan</h1>
    <p>Unggah laporan dengan beberapa foto. Teks dirapikan otomatis oleh AI dan dapat dicetak ke PDF.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <p class="footer-actions" style="margin-bottom:18px;">
      <a class="btn btn-primary" href="<?= url('anggota/laporan_form.php') ?>">+ Buat Laporan Baru</a>
      <a class="btn btn-ghost" href="<?= url('admin/index.php') ?>">Kembali ke Dashboard</a>
    </p>

    <?php if (!$items): ?>
      <div class="empty">Anda belum membuat laporan kegiatan.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Judul</th><th>Waktu Kegiatan</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><strong><?= e($it['judul']) ?></strong></td>
                <td><?= e($it['waktu_kegiatan'] ? date('d/m/Y H:i', strtotime($it['waktu_kegiatan'])) : '-') ?></td>
                <td><span class="tag tag-<?= e($it['status_review']) ?>"><?= e($it['status_review']) ?></span></td>
                <td><?= e(format_tanggal($it['created_at'])) ?></td>
                <td>
                  <div class="table-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= url('laporan_cetak.php?id=' . (int) $it['id']) ?>" target="_blank" rel="noopener">Cetak / PDF</a>
                    <?php if ($it['status_review'] !== 'disetujui'): ?>
                      <a class="btn btn-sm btn-ghost" href="<?= url('anggota/laporan_form.php?id=' . (int) $it['id']) ?>">Edit</a>
                      <form method="post" data-confirm="Hapus laporan ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
