<?php
/**
 * Setup awal: buat akun Super Admin pertama dan qr_secret.
 * Jalankan sekali setelah import install.sql, lalu HAPUS file ini.
 */
require_once __DIR__ . '/includes/config.php';

$installed = false;
$error = '';
$done = false;

try {
    $count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $installed = $count > 0;
} catch (Throwable $e) {
    $error = 'Tabel belum ada. Impor install.sql lewat phpMyAdmin terlebih dahulu.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$installed) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($nama === '' || $email === '' || strlen($pass) < 8) {
        $error = 'Nama, email, dan password (minimal 8 karakter) wajib diisi.';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "INSERT INTO users (nama_lengkap, email, password_hash, role, status)
             VALUES (?, ?, ?, 'super_admin', 'active')"
        );
        $stmt->execute([$nama, $email, $hash]);

        // Isi qr_secret jika masih kosong.
        $cur = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
        $cur->execute(['qr_secret']);
        if (($cur->fetchColumn() ?: '') === '') {
            set_setting('qr_secret', bin2hex(random_bytes(32)));
        }
        $done = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup Awal - GISBEI UPI YPTK Padang</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#FCF0E0;color:#5D0C14;margin:0;padding:40px 16px}
    .box{max-width:520px;margin:0 auto;background:#fff;border:1px solid #e8d5c0;border-radius:14px;padding:28px}
    h1{margin:0 0 8px;color:#5D0C14}
    label{display:block;margin:14px 0 6px;font-weight:600}
    input{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #cbb8a4;border-radius:8px;font-size:15px}
    button{margin-top:20px;background:#9B3B3B;color:#fff;border:0;padding:12px 18px;border-radius:8px;font-size:15px;cursor:pointer}
    .ok{background:#e7f5ea;border:1px solid #a8d5b3;padding:14px;border-radius:8px}
    .err{background:#fdeaea;border:1px solid #e0a3a3;padding:14px;border-radius:8px}
    a{color:#9B3B3B}
  </style>
</head>
<body>
<div class="box">
  <h1>Setup Awal GISBEI</h1>
  <?php if ($error): ?>
    <div class="err"><?= e($error) ?></div>
  <?php endif; ?>

  <?php if ($done): ?>
    <div class="ok">
      <strong>Berhasil.</strong> Akun Super Admin sudah dibuat.
      <p>Silakan <a href="<?= url('login.php') ?>">masuk di sini</a>.</p>
      <p><strong>Penting:</strong> hapus file <code>setup.php</code> dari server setelah ini.</p>
    </div>
  <?php elseif ($installed): ?>
    <div class="ok">
      <strong>Setup sudah selesai.</strong> Akun pengguna sudah ada.
      <p><a href="<?= url('login.php') ?>">Masuk ke website</a></p>
      <p>Hapus file <code>setup.php</code> dari server untuk keamanan.</p>
    </div>
  <?php else: ?>
    <p>Buat akun <strong>Super Admin</strong> pertama. Setelah ini, anggota mendaftar sendiri dan menunggu persetujuan.</p>
    <form method="post">
      <label>Nama Lengkap</label>
      <input type="text" name="nama" required value="<?= e($_POST['nama'] ?? '') ?>">
      <label>Email</label>
      <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
      <label>Password (min. 8 karakter)</label>
      <input type="password" name="password" required minlength="8">
      <button type="submit">Buat Super Admin</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
