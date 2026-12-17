<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('manage_emiten');
$pageTitle = 'Data Emiten';

$tab = $_GET['tab'] ?? 'emiten';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    // ---- Emiten ----
    if ($action === 'save_emiten') {
        $id = (int) ($_POST['id'] ?? 0);
        $kode = strtoupper(trim($_POST['kode_emiten'] ?? ''));
        $nama = trim($_POST['nama_emiten'] ?? '');
        $sektorId = (int) ($_POST['sektor_id'] ?? 0) ?: null;
        $subId = (int) ($_POST['sub_sektor_id'] ?? 0) ?: null;
        if ($kode === '' || $nama === '') {
            flash('Kode dan nama emiten wajib diisi.', 'error');
        } else {
            try {
                if ($id > 0) {
                    $pdo->prepare('UPDATE emiten SET kode_emiten=?, nama_emiten=?, sektor_id=?, sub_sektor_id=? WHERE id=?')
                        ->execute([$kode, $nama, $sektorId, $subId, $id]);
                    flash('Emiten diperbarui.');
                } else {
                    $pdo->prepare('INSERT INTO emiten (kode_emiten, nama_emiten, sektor_id, sub_sektor_id) VALUES (?,?,?,?)')
                        ->execute([$kode, $nama, $sektorId, $subId]);
                    flash('Emiten ditambahkan.');
                }
            } catch (Throwable $e) {
                flash('Kode emiten sudah ada atau data tidak valid.', 'error');
            }
        }
        redirect('admin/emiten.php?tab=emiten');
    }
    if ($action === 'delete_emiten') {
        $pdo->prepare('DELETE FROM emiten WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Emiten dihapus.');
        redirect('admin/emiten.php?tab=emiten');
    }

    // ---- Sektor ----
    if ($action === 'save_sektor') {
        $id = (int) ($_POST['id'] ?? 0);
        $nama = trim($_POST['nama_sektor'] ?? '');
        $lynk = trim($_POST['link_lynk_id'] ?? '');
        if ($nama === '') {
            flash('Nama sektor wajib diisi.', 'error');
        } elseif ($id > 0) {
            $pdo->prepare('UPDATE sektor SET nama_sektor=?, link_lynk_id=? WHERE id=?')->execute([$nama, $lynk, $id]);
            flash('Sektor diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO sektor (nama_sektor, link_lynk_id) VALUES (?,?)')->execute([$nama, $lynk]);
            flash('Sektor ditambahkan.');
        }
        redirect('admin/emiten.php?tab=sektor');
    }
    if ($action === 'delete_sektor') {
        $pdo->prepare('DELETE FROM sektor WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Sektor dihapus.');
        redirect('admin/emiten.php?tab=sektor');
    }

    // ---- Sub-Sektor ----
    if ($action === 'save_sub') {
        $id = (int) ($_POST['id'] ?? 0);
        $sektorId = (int) ($_POST['sektor_id'] ?? 0);
        $nama = trim($_POST['nama_sub_sektor'] ?? '');
        $lynk = trim($_POST['link_lynk_id'] ?? '');
        if ($nama === '' || $sektorId <= 0) {
            flash('Sektor dan nama sub-sektor wajib diisi.', 'error');
        } elseif ($id > 0) {
            $pdo->prepare('UPDATE sub_sektor SET sektor_id=?, nama_sub_sektor=?, link_lynk_id=? WHERE id=?')
                ->execute([$sektorId, $nama, $lynk, $id]);
            flash('Sub-sektor diperbarui.');
        } else {
            $pdo->prepare('INSERT INTO sub_sektor (sektor_id, nama_sub_sektor, link_lynk_id) VALUES (?,?,?)')
                ->execute([$sektorId, $nama, $lynk]);
            flash('Sub-sektor ditambahkan.');
        }
        redirect('admin/emiten.php?tab=sub');
    }
    if ($action === 'delete_sub') {
        $pdo->prepare('DELETE FROM sub_sektor WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Sub-sektor dihapus.');
        redirect('admin/emiten.php?tab=sub');
    }

    // ---- Import CSV ----
    if ($action === 'import_csv' && !empty($_FILES['csv']['tmp_name'])) {
        $fh = fopen($_FILES['csv']['tmp_name'], 'r');
        if (!$fh) {
            flash('File CSV tidak dapat dibaca.', 'error');
            redirect('admin/emiten.php?tab=import');
        }
        $header = fgetcsv($fh);
        $inserted = 0; $updated = 0; $skipped = 0;
        // Cari/buat helper
        $findSektor = $pdo->prepare('SELECT id FROM sektor WHERE nama_sektor = ? LIMIT 1');
        $insSektor  = $pdo->prepare('INSERT INTO sektor (nama_sektor) VALUES (?)');
        $findSub    = $pdo->prepare('SELECT id FROM sub_sektor WHERE nama_sub_sektor = ? AND sektor_id = ? LIMIT 1');
        $insSub     = $pdo->prepare('INSERT INTO sub_sektor (sektor_id, nama_sub_sektor) VALUES (?,?)');
        $findEmiten = $pdo->prepare('SELECT id FROM emiten WHERE kode_emiten = ? LIMIT 1');
        $insEmiten  = $pdo->prepare('INSERT INTO emiten (kode_emiten, nama_emiten, sektor_id, sub_sektor_id) VALUES (?,?,?,?)');
        $updEmiten  = $pdo->prepare('UPDATE emiten SET nama_emiten=?, sektor_id=?, sub_sektor_id=? WHERE id=?');

        while (($row = fgetcsv($fh)) !== false) {
            if (!$row || (count($row) === 0)) continue;
            $kode = strtoupper(trim($row[0] ?? ''));
            $nama = trim($row[1] ?? '');
            $namaSektor = trim($row[2] ?? '');
            $namaSub = trim($row[3] ?? '');
            if ($kode === '' || $nama === '') { $skipped++; continue; }

            $sektorId = null; $subId = null;
            if ($namaSektor !== '') {
                $findSektor->execute([$namaSektor]);
                $sektorId = $findSektor->fetchColumn();
                if (!$sektorId) {
                    $insSektor->execute([$namaSektor]);
                    $sektorId = $pdo->lastInsertId();
                }
                if ($namaSub !== '') {
                    $findSub->execute([$namaSub, $sektorId]);
                    $subId = $findSub->fetchColumn();
                    if (!$subId) {
                        $insSub->execute([$sektorId, $namaSub]);
                        $subId = $pdo->lastInsertId();
                    }
                }
            }
            $findEmiten->execute([$kode]);
            $eid = $findEmiten->fetchColumn();
            if ($eid) {
                $updEmiten->execute([$nama, $sektorId, $subId, $eid]);
                $updated++;
            } else {
                $insEmiten->execute([$kode, $nama, $sektorId, $subId]);
                $inserted++;
            }
        }
        fclose($fh);
        flash("Import selesai: $inserted baru, $updated diperbarui, $skipped dilewati.");
        redirect('admin/emiten.php?tab=emiten');
    }
}

$editEmiten = null;
if (isset($_GET['edit']) && $tab === 'emiten') {
    $st = $pdo->prepare('SELECT * FROM emiten WHERE id = ?');
    $st->execute([(int) $_GET['edit']]);
    $editEmiten = $st->fetch() ?: null;
}
$editSektor = null;
if (isset($_GET['edit']) && $tab === 'sektor') {
    $st = $pdo->prepare('SELECT * FROM sektor WHERE id = ?');
    $st->execute([(int) $_GET['edit']]);
    $editSektor = $st->fetch() ?: null;
}
$editSub = null;
if (isset($_GET['edit']) && $tab === 'sub') {
    $st = $pdo->prepare('SELECT * FROM sub_sektor WHERE id = ?');
    $st->execute([(int) $_GET['edit']]);
    $editSub = $st->fetch() ?: null;
}

$sektors = $pdo->query('SELECT * FROM sektor ORDER BY nama_sektor')->fetchAll();
$subs = $pdo->query('SELECT ss.*, s.nama_sektor FROM sub_sektor ss LEFT JOIN sektor s ON s.id = ss.sektor_id ORDER BY s.nama_sektor, ss.nama_sub_sektor')->fetchAll();
$emiten = $pdo->query('SELECT e.*, s.nama_sektor, ss.nama_sub_sektor FROM emiten e LEFT JOIN sektor s ON s.id=e.sektor_id LEFT JOIN sub_sektor ss ON ss.id=e.sub_sektor_id ORDER BY e.kode_emiten')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="filter-bar">
  <a class="btn btn-sm <?= $tab === 'emiten' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/emiten.php?tab=emiten') ?>">Emiten (<?= count($emiten) ?>)</a>
  <a class="btn btn-sm <?= $tab === 'sektor' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/emiten.php?tab=sektor') ?>">Sektor (<?= count($sektors) ?>)</a>
  <a class="btn btn-sm <?= $tab === 'sub' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/emiten.php?tab=sub') ?>">Sub-Sektor (<?= count($subs) ?>)</a>
  <a class="btn btn-sm <?= $tab === 'import' ? 'btn-primary' : 'btn-ghost' ?>" href="<?= url('admin/emiten.php?tab=import') ?>">Import CSV</a>
</div>

<?php if ($tab === 'emiten'): ?>
  <div class="split">
    <div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Kode</th><th>Nama</th><th>Sektor</th><th>Sub-Sektor</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($emiten as $e): ?>
              <tr>
                <td><strong><?= e($e['kode_emiten']) ?></strong></td>
                <td><?= e($e['nama_emiten']) ?></td>
                <td><?= e($e['nama_sektor'] ?: '-') ?></td>
                <td><?= e($e['nama_sub_sektor'] ?: '-') ?></td>
                <td>
                  <div class="table-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= url('admin/emiten.php?tab=emiten&edit=' . (int) $e['id']) ?>">Edit</a>
                    <form method="post" data-confirm="Hapus emiten ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete_emiten"><input type="hidden" name="id" value="<?= (int) $e['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div>
      <div class="form-card">
        <h3><?= $editEmiten ? 'Edit Emiten' : 'Tambah Emiten' ?></h3>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save_emiten">
          <input type="hidden" name="id" value="<?= $editEmiten ? (int) $editEmiten['id'] : 0 ?>">
          <label>Kode Emiten</label>
          <input type="text" name="kode_emiten" required maxlength="10" value="<?= e($editEmiten['kode_emiten'] ?? '') ?>">
          <label>Nama Emiten</label>
          <input type="text" name="nama_emiten" required value="<?= e($editEmiten['nama_emiten'] ?? '') ?>">
          <label>Sektor</label>
          <select name="sektor_id">
            <option value="0">- Pilih -</option>
            <?php foreach ($sektors as $s): ?>
              <option value="<?= (int) $s['id'] ?>" <?= ($editEmiten['sektor_id'] ?? 0) == $s['id'] ? 'selected' : '' ?>><?= e($s['nama_sektor']) ?></option>
            <?php endforeach; ?>
          </select>
          <label>Sub-Sektor</label>
          <select name="sub_sektor_id">
            <option value="0">- Pilih -</option>
            <?php foreach ($subs as $ss): ?>
              <option value="<?= (int) $ss['id'] ?>" <?= ($editEmiten['sub_sektor_id'] ?? 0) == $ss['id'] ? 'selected' : '' ?>><?= e($ss['nama_sub_sektor']) ?> (<?= e($ss['nama_sektor']) ?>)</option>
            <?php endforeach; ?>
          </select>
          <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $editEmiten ? 'Simpan' : 'Tambah' ?></button>
            <?php if ($editEmiten): ?><a class="btn btn-ghost" href="<?= url('admin/emiten.php?tab=emiten') ?>">Batal</a><?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php elseif ($tab === 'sektor'): ?>
  <div class="split">
    <div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Sektor</th><th>Link Lynk.id</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($sektors as $s): ?>
              <tr>
                <td><strong><?= e($s['nama_sektor']) ?></strong></td>
                <td class="small"><?= e($s['link_lynk_id'] ?: '-') ?></td>
                <td>
                  <div class="table-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= url('admin/emiten.php?tab=sektor&edit=' . (int) $s['id']) ?>">Edit</a>
                    <form method="post" data-confirm="Hapus sektor ini? Sub-sektor terkait ikut terhapus."><?= csrf_field() ?><input type="hidden" name="action" value="delete_sektor"><input type="hidden" name="id" value="<?= (int) $s['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div>
      <div class="form-card">
        <h3><?= $editSektor ? 'Edit Sektor' : 'Tambah Sektor' ?></h3>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save_sektor">
          <input type="hidden" name="id" value="<?= $editSektor ? (int) $editSektor['id'] : 0 ?>">
          <label>Nama Sektor</label>
          <input type="text" name="nama_sektor" required value="<?= e($editSektor['nama_sektor'] ?? '') ?>">
          <label>Link Lynk.id (opsional)</label>
          <input type="url" name="link_lynk_id" value="<?= e($editSektor['link_lynk_id'] ?? '') ?>">
          <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $editSektor ? 'Simpan' : 'Tambah' ?></button>
            <?php if ($editSektor): ?><a class="btn btn-ghost" href="<?= url('admin/emiten.php?tab=sektor') ?>">Batal</a><?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php elseif ($tab === 'sub'): ?>
  <div class="split">
    <div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Sub-Sektor</th><th>Sektor</th><th>Link Lynk.id</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($subs as $ss): ?>
              <tr>
                <td><strong><?= e($ss['nama_sub_sektor']) ?></strong></td>
                <td><?= e($ss['nama_sektor'] ?: '-') ?></td>
                <td class="small"><?= e($ss['link_lynk_id'] ?: '-') ?></td>
                <td>
                  <div class="table-actions">
                    <a class="btn btn-sm btn-ghost" href="<?= url('admin/emiten.php?tab=sub&edit=' . (int) $ss['id']) ?>">Edit</a>
                    <form method="post" data-confirm="Hapus sub-sektor ini?"><?= csrf_field() ?><input type="hidden" name="action" value="delete_sub"><input type="hidden" name="id" value="<?= (int) $ss['id'] ?>"><button class="btn btn-sm btn-danger" type="submit">Hapus</button></form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div>
      <div class="form-card">
        <h3><?= $editSub ? 'Edit Sub-Sektor' : 'Tambah Sub-Sektor' ?></h3>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save_sub">
          <input type="hidden" name="id" value="<?= $editSub ? (int) $editSub['id'] : 0 ?>">
          <label>Sektor</label>
          <select name="sektor_id" required>
            <option value="">- Pilih -</option>
            <?php foreach ($sektors as $s): ?>
              <option value="<?= (int) $s['id'] ?>" <?= ($editSub['sektor_id'] ?? 0) == $s['id'] ? 'selected' : '' ?>><?= e($s['nama_sektor']) ?></option>
            <?php endforeach; ?>
          </select>
          <label>Nama Sub-Sektor</label>
          <input type="text" name="nama_sub_sektor" required value="<?= e($editSub['nama_sub_sektor'] ?? '') ?>">
          <label>Link Lynk.id (opsional)</label>
          <input type="url" name="link_lynk_id" value="<?= e($editSub['link_lynk_id'] ?? '') ?>">
          <div class="form-actions">
            <button class="btn btn-primary" type="submit"><?= $editSub ? 'Simpan' : 'Tambah' ?></button>
            <?php if ($editSub): ?><a class="btn btn-ghost" href="<?= url('admin/emiten.php?tab=sub') ?>">Batal</a><?php endif; ?>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php else: ?>
  <div class="form-card" style="max-width:620px;">
    <h3>Import Data Emiten (CSV)</h3>
    <p class="muted">Format kolom: <code>kode_emiten, nama_emiten, nama_sektor, nama_sub_sektor</code> (tanpa baris judul atau dengan baris judul; baris yang tidak valid dilewati).</p>
    <form method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="import_csv">
      <label>File CSV</label>
      <input type="file" name="csv" accept=".csv,text/csv" required>
      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Import</button>
      </div>
    </form>
    <p class="hint mt-16">Contoh isi CSV:<br><code>BBCA, Bank Central Asia Tbk, Keuangan, Bank</code></p>
  </div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
