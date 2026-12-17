<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('manage_outlook');
$pageTitle = 'Market Outlook';

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$edit = null;
if ($editId > 0) {
    $st = $pdo->prepare('SELECT * FROM market_outlook WHERE id = ?');
    $st->execute([$editId]);
    $edit = $st->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'delete') {
        $pdo->prepare('DELETE FROM market_outlook WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Market Outlook dihapus.');
        redirect('admin/outlook.php');
    }
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
        $judul = trim($_POST['judul'] ?? '');
        $ringkasan = trim($_POST['ringkasan'] ?? '');
        $isi = trim($_POST['isi_lengkap'] ?? '');
        if ($judul === '' || $tanggal === '') {
            flash('Tanggal dan judul wajib diisi.', 'error');
            redirect('admin/outlook.php');
        }
        if ($id > 0) {
            $pdo->prepare('UPDATE market_outlook SET tanggal=?, judul=?, ringkasan=?, isi_lengkap=? WHERE id=?')
                ->execute([$tanggal, $judul, $ringkasan, $isi, $id]);
            flash('Market Outlook diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO market_outlook (tanggal, judul, ringkasan, isi_lengkap, author_id) VALUES (?,?,?,?,?)')
                ->execute([$tanggal, $judul, $ringkasan, $isi, $user['id']]);
            flash('Market Outlook ditambahkan.');
        }
        redirect('admin/outlook.php');
    }
}

$items = $pdo->query('SELECT * FROM market_outlook ORDER BY tanggal DESC, id DESC')->fetchAll();
include __DIR__ . '/includes/header.php';
?>
<div class="split">
  <div>
    <h2 class="section-title">Daftar Market Outlook</h2>
    <?php if (!$items): ?>
      <div class="empty">Belum ada Market Outlook.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Tanggal</th><th>Judul</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><?= e(format_tanggal($it['tanggal'])) ?></td>
                <td><strong><?= e($it['judul']) ?></strong></td>
                <td>
                  <div class="table-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= url('admin/outlook.php?edit=' . (int) $it['id']) ?>">Edit</a>
                    <form method="post" data-confirm="Hapus Market Outlook ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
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
      <h3><?= $edit ? 'Edit Outlook' : 'Tambah Outlook' ?></h3>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $edit ? (int) $edit['id'] : 0 ?>">
        <label>Tanggal</label>
        <input type="date" name="tanggal" required value="<?= e($edit['tanggal'] ?? date('Y-m-d')) ?>">
        <label>Judul</label>
        <input type="text" name="judul" required value="<?= e($edit['judul'] ?? '') ?>">
        <label>Ringkasan</label>
        <textarea name="ringkasan" rows="2"><?= e($edit['ringkasan'] ?? '') ?></textarea>
        <label>Isi Lengkap</label>
        <textarea name="isi_lengkap" rows="7"><?= e($edit['isi_lengkap'] ?? '') ?></textarea>
        <div class="form-actions">
          <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Tambah' ?></button>
          <?php if ($edit): ?><a class="btn btn-ghost" href="<?= url('admin/outlook.php') ?>">Batal</a><?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
