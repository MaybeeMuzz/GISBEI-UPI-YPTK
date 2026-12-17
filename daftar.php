<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Daftar Anggota';
if (is_logged_in()) {
    redirect('admin/index.php');
}

$error = '';
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $noWa = trim($_POST['no_wa'] ?? '');
    $divisi = $_POST['divisi'] ?? '';
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if ($nama === '' || $email === '' || $pass === '') {
        $error = 'Nama, email, dan password wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($pass) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($pass !== $pass2) {
        $error = 'Konfirmasi password tidak sama.';
    } elseif ($divisi !== '' && !in_array($divisi, daftar_divisi(), true)) {
        $error = 'Divisi tidak valid.';
    } else {
        $cek = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $error = 'Email sudah terdaftar. Silakan masuk.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO users (nama_lengkap, email, no_wa, password_hash, role, divisi, status)
                 VALUES (?, ?, ?, ?, "anggota", ?, "pending")'
            );
            $stmt->execute([
                $nama,
                $email,
                $noWa !== '' ? $noWa : null,
                password_hash($pass, PASSWORD_DEFAULT),
                $divisi !== '' ? $divisi : null,
            ]);
            $success = true;
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Pendaftaran Anggota</h1>
    <p>Daftar sebagai anggota Galeri Investasi Syariah BEI UPI YPTK Padang.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:640px;">
    <?php if ($success): ?>
      <div class="card">
        <div class="alert alert-success">
          <strong>Pendaftaran berhasil dikirim.</strong> Akun Anda berstatus <strong>menunggu persetujuan</strong>.
          Anda akan dapat masuk setelah disetujui oleh Super Admin, HR, atau Direktur/Ketua.
        </div>
        <p class="mt-16"><a class="btn btn-primary" href="<?= url('login.php') ?>">Ke Halaman Masuk</a></p>
      </div>
    <?php else: ?>
      <div class="form-card">
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <label>Nama Lengkap</label>
          <input type="text" name="nama_lengkap" required value="<?= e($_POST['nama_lengkap'] ?? '') ?>">
          <label>Email Aktif</label>
          <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
          <label>Nomor WhatsApp</label>
          <input type="text" name="no_wa" placeholder="08xxxxxxxxxx" value="<?= e($_POST['no_wa'] ?? '') ?>">
          <label>Divisi yang Diminati (opsional)</label>
          <select name="divisi">
            <option value="">- Pilih divisi -</option>
            <?php foreach (daftar_divisi() as $d): ?>
              <option value="<?= e($d) ?>" <?= ($_POST['divisi'] ?? '') === $d ? 'selected' : '' ?>><?= e($d) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="form-row">
            <div>
              <label>Password (min. 8 karakter)</label>
              <input type="password" name="password" required minlength="8">
            </div>
            <div>
              <label>Ulangi Password</label>
              <input type="password" name="password2" required minlength="8">
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn btn-primary">Daftar</button>
            <a class="btn btn-ghost" href="<?= url('login.php') ?>">Sudah punya akun? Masuk</a>
          </div>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
