<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('manage_edukasi');
$pageTitle = 'Kelola Edukasi';

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$edit = null;
if ($editId > 0) {
    $st = $pdo->prepare('SELECT * FROM edukasi WHERE id = ?');
    $st->execute([$editId]);
    $edit = $st->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM edukasi WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Materi edukasi dihapus.');
        redirect('admin/edukasi.php');
    }
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $judul = trim($_POST['judul'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $tipe = $_POST['tipe_konten'] ?? 'artikel';
        $isi = trim($_POST['isi_singkat'] ?? '');
        $videoUrl = trim($_POST['video_url'] ?? '');
        if (!in_array($tipe, ['pdf', 'video', 'artikel'], true)) $tipe = 'artikel';
        if ($judul === '') {
            flash('Judul wajib diisi.', 'error');
            redirect('admin/edukasi.php');
        }
        $fileUrl = $edit['file_url'] ?? null;
        if (!empty($_FILES['file']['tmp_name'])) {
            $up = upload_berkas($_FILES['file'], 'edukasi');
            if ($up) {
                $fileUrl = $up;
            } else {
                flash('File gagal diunggah. Gunakan gambar JPG/PNG/WEBP atau PDF maks. 5MB.', 'error');
            }
        }
        if ($id > 0) {
            $pdo->prepare('UPDATE edukasi SET judul=?, kategori=?, tipe_konten=?, isi_singkat=?, file_url=?, video_url=? WHERE id=?')
                ->execute([$judul, $kategori, $tipe, $isi, $fileUrl, $videoUrl ?: null, $id]);
            flash('Materi edukasi diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO edukasi (judul, kategori, tipe_konten, isi_singkat, file_url, video_url, author_id) VALUES (?,?,?,?,?,?,?)')
                ->execute([$judul, $kategori, $tipe, $isi, $fileUrl, $videoUrl ?: null, $user['id']]);
            flash('Materi edukasi ditambahkan.');
        }
        redirect('admin/edukasi.php');
    }
}

$items = $pdo->query('SELECT * FROM edukasi ORDER BY created_at DESC, id DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="split">
  <div>
    <h2 class="section-title">Daftar Materi Edukasi</h2>
    <?php if (!$items): ?>
      <div class="empty">Belum ada materi edukasi.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Judul</th><th>Tipe</th><th>Kategori</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><strong><?= e($it['judul']) ?></strong></td>
                <td><span class="tag tag-diajukan"><?= e(strtoupper($it['tipe_konten'])) ?></span></td>
                <td><?= e($it['kategori'] ?: '-') ?></td>
                <td>
                  <div class="table-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= url('admin/edukasi.php?edit=' . (int) $it['id']) ?>">Edit</a>
                    <form method="post" data-confirm="Hapus materi ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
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
      <h3><?= $edit ? 'Edit Materi' : 'Tambah Materi' ?></h3>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $edit ? (int) $edit['id'] : 0 ?>">
        <label>Judul</label>
        <input type="text" name="judul" required value="<?= e($edit['judul'] ?? '') ?>">
        <label>Kategori</label>
        <input type="text" name="kategori" placeholder="mis. Saham Syariah" value="<?= e($edit['kategori'] ?? '') ?>">
        <label>Tipe Konten</label>
        <select name="tipe_konten">
          <?php foreach (['artikel' => 'Artikel', 'video' => 'Video', 'pdf' => 'PDF'] as $val => $lbl): ?>
            <option value="<?= $val ?>" <?= ($edit['tipe_konten'] ?? 'artikel') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
          <?php endforeach; ?>
        </select>
        <label>Isi Singkat</label>
        <textarea name="isi_singkat" rows="3"><?= e($edit['isi_singkat'] ?? '') ?></textarea>
        <label>Tautan Video (untuk tipe Video)</label>
        <input type="url" name="video_url" placeholder="https://youtube.com/..." value="<?= e($edit['video_url'] ?? '') ?>">
        <label>File Materi (opsional, gambar atau PDF maks. 5MB)</label>
        <input type="file" name="file" accept="image/*,.pdf,application/pdf">
        <p class="hint">Untuk file lebih dari 5MB, unggah lewat File Manager InfinityFree lalu isi path-nya di database kolom <code>file_url</code>.</p>
        <div class="form-actions">
          <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah' ?></button>
          <?php if ($edit): ?><a class="btn btn-ghost" href="<?= url('admin/edukasi.php') ?>">Batal</a><?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
