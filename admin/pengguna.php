<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('manage_pengguna');
$pageTitle = 'Kelola Anggota';
$canChangeRole = in_array($user['role'], ['super_admin', 'direktur'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'set_status' && $id > 0 && $id !== (int) $user['id']) {
        $status = $_POST['status'] ?? '';
        if (in_array($status, ['pending', 'active', 'rejected'], true)) {
            $pdo->prepare('UPDATE users SET status = ? WHERE id = ?')->execute([$status, $id]);
            flash('Status anggota diperbarui menjadi ' . $status . '.');
        }
    } elseif ($action === 'update' && $id > 0) {
        $role = $_POST['role'] ?? 'anggota';
        $divisi = $_POST['divisi'] ?? '';
        $status = $_POST['status'] ?? 'pending';
        if (!in_array($role, daftar_role(), true)) $role = 'anggota';
        if (!in_array($status, ['pending', 'active', 'rejected'], true)) $status = 'pending';
        if ($divisi !== '' && !in_array($divisi, daftar_divisi(), true)) $divisi = '';

        if (!$canChangeRole) {
            // HR hanya boleh mengubah status & divisi, peran dipertahankan.
            $cur = $pdo->prepare('SELECT role FROM users WHERE id = ?');
            $cur->execute([$id]);
            $role = $cur->fetchColumn() ?: 'anggota';
            if ($role === 'super_admin' || $role === 'direktur') {
                $role = 'anggota';
            }
        }
        if ($id === (int) $user['id'] && $role !== $user['role']) {
            flash('Anda tidak dapat menurunkan peran akun sendiri.', 'error');
        } else {
            $pdo->prepare('UPDATE users SET role = ?, divisi = ?, status = ? WHERE id = ?')
                ->execute([$role, $divisi !== '' ? $divisi : null, $status, $id]);
            flash('Data anggota diperbarui.');
        }
    } elseif ($action === 'delete' && $id > 0 && $id !== (int) $user['id']) {
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        flash('Anggota dihapus.');
    }
    redirect('admin/pengguna.php');
}

$filterStatus = $_GET['status'] ?? '';
$sql = 'SELECT * FROM users';
$params = [];
if (in_array($filterStatus, ['pending', 'active', 'rejected'], true)) {
    $sql .= ' WHERE status = ?';
    $params[] = $filterStatus;
}
$sql .= " ORDER BY FIELD(status, 'pending', 'active', 'rejected'), created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="filter-bar">
  <a class="btn btn-sm <?= $filterStatus === '' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/pengguna.php') ?>">Semua</a>
  <a class="btn btn-sm <?= $filterStatus === 'pending' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/pengguna.php?status=pending') ?>">Menunggu</a>
  <a class="btn btn-sm <?= $filterStatus === 'active' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/pengguna.php?status=active') ?>">Aktif</a>
  <a class="btn btn-sm <?= $filterStatus === 'rejected' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/pengguna.php?status=rejected') ?>">Ditolak</a>
</div>

<?php if (!$users): ?>
  <div class="empty">Belum ada pengguna.</div>
<?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Email / WA</th>
          <th>Peran &amp; Divisi</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?= e($u['nama_lengkap']) ?></strong><br><span class="small muted">Daftar <?= e(format_tanggal($u['created_at'])) ?></span></td>
            <td><?= e($u['email']) ?><br><span class="small muted"><?= e($u['no_wa'] ?: '-') ?></span></td>
            <td>
              <form method="post" style="display:grid;gap:6px;min-width:160px;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                <select name="role" <?= $canChangeRole ? '' : 'disabled' ?>>
                  <?php foreach (daftar_role() as $r): ?>
                    <option value="<?= e($r) ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= e(role_label($r)) ?></option>
                  <?php endforeach; ?>
                </select>
                <select name="divisi">
                  <option value="">- Tanpa divisi -</option>
                  <?php foreach (daftar_divisi() as $d): ?>
                    <option value="<?= e($d) ?>" <?= $u['divisi'] === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                  <?php endforeach; ?>
                </select>
                <select name="status">
                  <option value="pending" <?= $u['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                  <option value="active" <?= $u['status'] === 'active' ? 'selected' : '' ?>>active</option>
                  <option value="rejected" <?= $u['status'] === 'rejected' ? 'selected' : '' ?>>rejected</option>
                </select>
                <button class="btn btn-sm" type="submit">Simpan</button>
              </form>
            </td>
            <td><span class="tag tag-<?= e($u['status']) ?>"><?= e($u['status']) ?></span></td>
            <td>
              <div class="table-actions">
                <?php if ($u['status'] !== 'active'): ?>
                  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="set_status"><input type="hidden" name="id" value="<?= (int) $u['id'] ?>"><input type="hidden" name="status" value="active"><button class="btn btn-sm" type="submit">Setujui</button></form>
                <?php endif; ?>
                <?php if ($u['status'] === 'pending'): ?>
                  <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="set_status"><input type="hidden" name="id" value="<?= (int) $u['id'] ?>"><input type="hidden" name="status" value="rejected"><button class="btn btn-sm btn-danger" type="submit">Tolak</button></form>
                <?php endif; ?>
                <?php if ((int) $u['id'] !== (int) $user['id']): ?>
                  <form method="post" data-confirm="Hapus anggota ini? Semua data terkait akan ikut terhapus."><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $u['id'] ?>"><button class="btn btn-sm btn-ghost" type="submit">Hapus</button></form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
