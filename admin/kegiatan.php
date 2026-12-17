<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('manage_kegiatan');
$pageTitle = 'Kegiatan / Event';

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$edit = null;
if ($editId > 0) {
    $st = $pdo->prepare('SELECT * FROM kegiatan WHERE id = ?');
    $st->execute([$editId]);
    $edit = $st->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM kegiatan WHERE id = ?')->execute([$id]);
        flash('Kegiatan dihapus.');
        redirect('admin/kegiatan.php');
    }
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $judul = trim($_POST['judul'] ?? '');
        $tanggal = $_POST['tanggal_event'] ?? '';
        $lokasi = trim($_POST['lokasi'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        if ($judul === '') {
            flash('Judul wajib diisi.', 'error');
            redirect('admin/kegiatan.php');
        }
        $bannerUrl = $edit['banner_url'] ?? null;
        if (!empty($_FILES['banner']['tmp_name'])) {
            $uploaded = upload_image($_FILES['banner'], 'kegiatan');
            if ($uploaded) {
                $bannerUrl = $uploaded;
            } else {
                flash('Banner gagal diunggah (pastikan gambar JPG/PNG/WEBP maks. 2MB).', 'error');
            }
        }
        if ($id > 0) {
            $pdo->prepare('UPDATE kegiatan SET judul=?, tanggal_event=?, lokasi=?, deskripsi=?, banner_url=? WHERE id=?')
                ->execute([$judul, $tanggal ?: null, $lokasi, $deskripsi, $bannerUrl, $id]);
            flash('Kegiatan diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO kegiatan (judul, tanggal_event, lokasi, deskripsi, banner_url, created_by) VALUES (?,?,?,?,?,?)')
                ->execute([$judul, $tanggal ?: null, $lokasi, $deskripsi, $bannerUrl, $user['id']]);
            flash('Kegiatan ditambahkan.');
        }
        redirect('admin/kegiatan.php');
    }
}

$items = $pdo->query('SELECT * FROM kegiatan ORDER BY tanggal_event DESC, id DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="split">
  <div>
    <h2 class="section-title">Daftar Kegiatan</h2>
    <?php if (!$items): ?>
      <div class="empty">Belum ada kegiatan.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Judul</th><th>Tanggal</th><th>Lokasi</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($items as $k): ?>
              <tr>
                <td><strong><?= e($k['judul']) ?></strong></td>
                <td><?= e(format_tanggal($k['tanggal_event'])) ?></td>
                <td><?= e($k['lokasi'] ?: '-') ?></td>
                <td>
                  <div class="table-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= url('admin/kegiatan.php?edit=' . (int) $k['id']) ?>">Edit</a>
                    <form method="post" data-confirm="Hapus kegiatan ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $k['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div>
    <div class="form-card">
      <h3><?= $edit ? 'Edit Kegiatan' : 'Tambah Kegiatan' ?></h3>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $edit ? (int) $edit['id'] : 0 ?>">
        <label>Judul</label>
        <input type="text" name="judul" required value="<?= e($edit['judul'] ?? '') ?>">
        <label>Tanggal Event</label>
        <input type="date" name="tanggal_event" value="<?= e($edit['tanggal_event'] ?? '') ?>">
        <label>Lokasi</label>
        <input type="text" name="lokasi" value="<?= e($edit['lokasi'] ?? '') ?>">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4"><?= e($edit['deskripsi'] ?? '') ?></textarea>
        <label>Banner (opsional, maks. 2MB)</label>
        <input type="file" name="banner" accept="image/*">
        <?php if (!empty($edit['banner_url'])): ?>
          <p class="small muted mt-16">Banner saat ini:</p>
          <img src="<?= e(url($edit['banner_url'])) ?>" alt="Banner" style="max-height:140px;border-radius:10px;">
        <?php endif; ?>
        <div class="form-actions">
          <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah' ?></button>
          <?php if ($edit): ?><a class="btn btn-ghost" href="<?= url('admin/kegiatan.php') ?>">Batal</a><?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
