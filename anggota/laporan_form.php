<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_active();
$pageTitle = 'Buat Laporan Kegiatan';

$editId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$edit = null;
$existingPhotos = [];
if ($editId > 0) {
    $st = $pdo->prepare('SELECT * FROM laporan_kegiatan WHERE id = ? AND user_id = ?');
    $st->execute([$editId, $user['id']]);
    $edit = $st->fetch();
    if (!$edit) {
        flash('Laporan tidak ditemukan.', 'error');
        redirect('anggota/laporan.php');
    }
    if ($edit['status_review'] === 'disetujui') {
        flash('Laporan yang sudah disetujui tidak dapat diedit.', 'error');
        redirect('anggota/laporan.php');
    }
    $pageTitle = 'Edit Laporan Kegiatan';
    $sp = $pdo->prepare('SELECT * FROM laporan_foto WHERE laporan_id = ?');
    $sp->execute([$editId]);
    $existingPhotos = $sp->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $judul = trim($_POST['judul'] ?? '');
    $waktu = $_POST['waktu_kegiatan'] ?? '';
    $deskripsi = trim($_POST['deskripsi_mentah'] ?? '');
    $pakaiAi = !empty($_POST['pakai_ai']);

    if ($judul === '' || $deskripsi === '') {
        flash('Judul dan deskripsi wajib diisi.', 'error');
        redirect('anggota/laporan_form.php' . ($editId ? '?id=' . $editId : ''));
    }

    // Normalisasi multi-upload foto[]
    $photos = [];
    if (!empty($_FILES['foto']) && is_array($_FILES['foto']['name'])) {
        $count = count($_FILES['foto']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['foto']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
            $photos[] = [
                'name' => $_FILES['foto']['name'][$i],
                'type' => $_FILES['foto']['type'][$i],
                'tmp_name' => $_FILES['foto']['tmp_name'][$i],
                'error' => $_FILES['foto']['error'][$i],
                'size' => $_FILES['foto']['size'][$i],
            ];
        }
    }

    $waktuDb = $waktu !== '' ? date('Y-m-d H:i:s', strtotime($waktu)) : null;
    $hasil = $deskripsi;
    $aiMessage = '';

    if ($pakaiAi) {
        $waktuLabel = $waktuDb ? date('d-m-Y H:i', strtotime($waktuDb)) . ' WIB' : date('d-m-Y H:i') . ' WIB';
        $res = groq_tidy_report($judul, $waktuLabel, $deskripsi);
        $hasil = $res['text'];
        $aiMessage = $res['message'];
        if (!$res['ok']) {
            flash($res['message'], 'info');
        }
    }

    if ($editId > 0) {
        $pdo->prepare('UPDATE laporan_kegiatan SET judul=?, waktu_kegiatan=?, deskripsi_mentah=?, hasil_ai=?, status_review="diajukan" WHERE id=? AND user_id=?')
            ->execute([$judul, $waktuDb, $deskripsi, $hasil, $editId, $user['id']]);
        $lapId = $editId;
        flash('Laporan diperbarui.');
    } else {
        $pdo->prepare('INSERT INTO laporan_kegiatan (user_id, judul, waktu_kegiatan, deskripsi_mentah, hasil_ai, status_review) VALUES (?,?,?,?,?, "diajukan")')
            ->execute([$user['id'], $judul, $waktuDb, $deskripsi, $hasil]);
        $lapId = (int) $pdo->lastInsertId();
        flash('Laporan berhasil dikirim.');
    }

    // Simpan foto (maks. 6 per unggahan, masing-masing maks. 2MB)
    $savedPhotos = 0;
    foreach (array_slice($photos, 0, 6) as $f) {
        $path = upload_image($f, 'laporan');
        if ($path) {
            $pdo->prepare('INSERT INTO laporan_foto (laporan_id, file_path) VALUES (?,?)')->execute([$lapId, $path]);
            $savedPhotos++;
        }
    }
    if ($savedPhotos > 0) {
        flash($savedPhotos . ' foto berhasil diunggah.');
    }
    if ($aiMessage && str_starts_with($aiMessage, 'Teks berhasil')) {
        flash($aiMessage);
    }

    redirect('anggota/laporan.php');
}

include __DIR__ . '/../includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1><?= $edit ? 'Edit Laporan Kegiatan' : 'Buat Laporan Kegiatan' ?></h1>
    <p>Isi kronologi kegiatan, unggah foto, dan aktifkan perapian AI bila diperlukan.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:780px;">
    <div class="form-card">
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>Judul Kegiatan</label>
        <input type="text" name="judul" required value="<?= e($edit['judul'] ?? '') ?>">
        <label>Waktu Kegiatan</label>
        <input type="datetime-local" name="waktu_kegiatan" value="<?= e($edit && $edit['waktu_kegiatan'] ? date('Y-m-d\TH:i', strtotime($edit['waktu_kegiatan'])) : '') ?>">
        <label>Deskripsi / Kronologi Kegiatan</label>
        <textarea name="deskripsi_mentah" rows="7" required placeholder="Ceritakan jalannya kegiatan: tema, peserta, narasumber, hasil yang dicapai."><?= e($edit['deskripsi_mentah'] ?? '') ?></textarea>

        <label>Foto Kegiatan (bisa pilih beberapa foto, maks. 2MB per foto)</label>
        <input type="file" name="foto[]" accept="image/*" multiple>
        <p class="hint">Disarankan 1&ndash;6 foto JPG/PNG. Foto akan otomatis disimpan bersama laporan.</p>

        <?php if ($existingPhotos): ?>
          <p class="small muted mt-16">Foto yang sudah tersimpan:</p>
          <div class="photo-grid">
            <?php foreach ($existingPhotos as $p): ?>
              <img src="<?= e(url($p['file_path'])) ?>" alt="Foto laporan">
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <label style="display:flex;align-items:flex-start;gap:8px;margin-top:18px;">
          <input type="checkbox" name="pakai_ai" value="1" checked style="width:auto;margin-top:4px;">
          <span>Rapikan teks otomatis dengan AI (Groq API) agar formal-akademis</span>
        </label>
        <p class="hint">Jika API key Groq belum diatur, teks mentah tetap disimpan apa adanya.</p>

        <div class="form-actions">
          <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Laporan' : 'Kirim Laporan' ?></button>
          <a class="btn btn-ghost" href="<?= url('anggota/laporan.php') ?>">Batal</a>
        </div>
      </form>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
