<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Masuk';
if (is_logged_in()) {
    redirect('admin/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if (!$u || !password_verify($pass, $u['password_hash'])) {
        $error = 'Email atau password salah.';
    } elseif ($u['status'] === 'pending') {
        $error = 'Akun Anda masih menunggu persetujuan admin. Silakan coba lagi nanti.';
    } elseif ($u['status'] === 'rejected') {
        $error = 'Pendaftaran akun Anda ditolak. Hubungi pengurus GISBEI.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $u['id'];
        $next = $_SESSION['redirect_after_login'] ?? '';
        unset($_SESSION['redirect_after_login']);
        flash('Selamat datang, ' . $u['nama_lengkap'] . '.', 'success');
        if ($next && str_starts_with($next, '/') && !str_starts_with($next, '//')) {
            header('Location: ' . $next);
            exit;
        }
        redirect('admin/index.php');
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Masuk</h1>
    <p>Masuk untuk mengelola konten (admin/divisi) atau mengakses fitur anggota.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:520px;">
    <div class="form-card">
      <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
      <form method="post" novalidate>
        <?= csrf_field() ?>
        <label>Email</label>
        <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" autofocus>
        <label>Password</label>
        <input type="password" name="password" required>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Masuk</button>
          <a class="btn btn-ghost" href="<?= url('daftar.php') ?>">Belum punya akun? Daftar</a>
        </div>
      </form>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
