<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('view_laporan');
$pageTitle = 'Review Laporan Kegiatan';
$canReview = can('review_laporan', $user);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $statusMap = ['setujui' => 'disetujui', 'revisi' => 'revisi', 'diajukan' => 'diajukan'];
    if ($canReview && isset($statusMap[$action]) && $id > 0) {
        $newStatus = $statusMap[$action];
        $pdo->prepare('UPDATE laporan_kegiatan SET status_review = ? WHERE id = ?')->execute([$newStatus, $id]);
        flash('Status laporan diperbarui menjadi "' . $newStatus . '".');
    }
    if ($canReview && $action === 'delete' && $id > 0) {
        $pdo->prepare('DELETE FROM laporan_kegiatan WHERE id = ?')->execute([$id]);
        flash('Laporan dihapus.');
    }
    redirect('admin/laporan.php' . (!empty($_POST['filter']) ? '?status=' . urlencode($_POST['filter']) : ''));
}

$filter = $_GET['status'] ?? '';
$sql = 'SELECT l.*, u.nama_lengkap, u.divisi, (SELECT COUNT(*) FROM laporan_foto f WHERE f.laporan_id = l.id) AS jumlah_foto
        FROM laporan_kegiatan l LEFT JOIN users u ON u.id = l.user_id';
$params = [];
if (in_array($filter, ['diajukan', 'disetujui', 'revisi'], true)) {
    $sql .= ' WHERE l.status_review = ?';
    $params[] = $filter;
}
$sql .= ' ORDER BY FIELD(l.status_review, "diajukan", "revisi", "disetujui"), l.created_at DESC';
$st = $pdo->prepare($sql);
$st->execute($params);
$items = $st->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="filter-bar">
  <a class="btn btn-sm <?= $filter === '' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/laporan.php') ?>">Semua</a>
  <a class="btn btn-sm <?= $filter === 'diajukan' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/laporan.php?status=diajukan') ?>">Diajukan</a>
  <a class="btn btn-sm <?= $filter === 'revisi' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/laporan.php?status=revisi') ?>">Revisi</a>
  <a class="btn btn-sm <?= $filter === 'disetujui' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/laporan.php?status=disetujui') ?>">Disetujui</a>
</div>

<?php if (!$items): ?>
  <div class="empty">Belum ada laporan kegiatan.</div>
<?php else: ?>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Judul &amp; Pelapor</th><th>Waktu</th><th>Foto</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td>
              <strong><?= e($it['judul']) ?></strong><br>
              <span class="small muted"><?= e($it['nama_lengkap'] ?: '-') ?><?= $it['divisi'] ? ' &middot; ' . e($it['divisi']) : '' ?></span>
            </td>
            <td><?= e($it['waktu_kegiatan'] ? date('d/m/Y H:i', strtotime($it['waktu_kegiatan'])) : '-') ?></td>
            <td><?= (int) $it['jumlah_foto'] ?> foto</td>
            <td><span class="tag tag-<?= e($it['status_review']) ?>"><?= e($it['status_review']) ?></span></td>
            <td>
              <div class="table-actions">
                <a class="btn btn-sm btn-ghost" href="<?= url('laporan_cetak.php?id=' . (int) $it['id']) ?>" target="_blank" rel="noopener">Lihat / PDF</a>
                <?php if ($canReview): ?>
                  <?php if ($it['status_review'] !== 'disetujui'): ?>
                    <form method="post" onsubmit="return confirm('Setujui laporan ini?')"><?= csrf_field() ?><input type="hidden" name="action" value="setujui"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><input type="hidden" name="filter" value="<?= e($filter) ?>"><button class="btn btn-sm" type="submit">Setujui</button></form>
                  <?php endif; ?>
                  <?php if ($it['status_review'] !== 'revisi'): ?>
                    <form method="post" onsubmit="return confirm('Minta revisi pada laporan ini?')"><?= csrf_field() ?><input type="hidden" name="action" value="revisi"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><input type="hidden" name="filter" value="<?= e($filter) ?>"><button class="btn btn-sm btn-ghost" type="submit">Minta Revisi</button></form>
                  <?php endif; ?>
                  <form method="post" data-confirm="Hapus laporan ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><input type="hidden" name="filter" value="<?= e($filter) ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php if (!$canReview): ?>
  <p class="hint mt-16">Mode lihat saja (Direktur/Ketua). Persetujuan dan revisi dilakukan oleh HR atau Super Admin.</p>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
