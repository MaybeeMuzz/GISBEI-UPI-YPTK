<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('view_absensi');
$pageTitle = 'Rekap Kehadiran';

$bulan = preg_match('/^\d{4}-\d{2}$/', $_GET['bulan'] ?? '') ? $_GET['bulan'] : date('Y-m');
$divisi = $_GET['divisi'] ?? '';
$export = isset($_GET['export']) && $_GET['export'] === 'csv';

$params = [$bulan];
$where = "WHERE DATE_FORMAT(a.tanggal, '%Y-%m') = ?";
if ($divisi !== '' && in_array($divisi, daftar_divisi(), true)) {
    $where .= ' AND u.divisi = ?';
    $params[] = $divisi;
} else {
    $divisi = '';
}

$sql = "SELECT a.*, u.nama_lengkap, u.divisi, u.email
        FROM absensi a JOIN users u ON u.id = a.user_id
        $where
        ORDER BY a.tanggal DESC, a.jam_masuk DESC";
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

if ($export) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rekap-kehadiran-' . $bulan . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Tanggal', 'Jam Masuk', 'Nama', 'Divisi', 'Email', 'Status']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['tanggal'], $r['jam_masuk'], $r['nama_lengkap'], $r['divisi'], $r['email'], $r['status']]);
    }
    fclose($out);
    exit;
}

// Rekap per anggota pada bulan terpilih
$sql2 = "SELECT u.nama_lengkap, u.divisi, COUNT(a.id) AS jumlah_hadir
         FROM users u LEFT JOIN absensi a ON a.user_id = u.id AND DATE_FORMAT(a.tanggal, '%Y-%m') = ?
         WHERE u.status = 'active' AND u.role = 'anggota'";
$params2 = [$bulan];
if ($divisi !== '') { $sql2 .= ' AND u.divisi = ?'; $params2[] = $divisi; }
$sql2 .= ' GROUP BY u.id ORDER BY jumlah_hadir DESC, u.nama_lengkap ASC';
$st2 = $pdo->prepare($sql2);
$st2->execute($params2);
$rekap = $st2->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<form method="get" class="filter-bar no-print">
  <input type="month" name="bulan" value="<?= e($bulan) ?>">
  <select name="divisi">
    <option value="">Semua Divisi</option>
    <?php foreach (daftar_divisi() as $d): ?>
      <option value="<?= e($d) ?>" <?= $divisi === $d ? 'selected' : '' ?>><?= e($d) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-sm" type="submit">Tampilkan</button>
  <a class="btn btn-sm btn-outline" href="<?= url('admin/absensi.php?bulan=' . urlencode($bulan) . '&divisi=' . urlencode($divisi) . '&export=csv') ?>">Unduh CSV</a>
  <button class="btn btn-sm btn-ghost" type="button" onclick="window.print()">Cetak</button>
</form>

<h2 class="section-title">Rekap per Anggota (<?= e($bulan) ?>)</h2>
<div class="table-wrap" style="margin-bottom:26px;">
  <table>
    <thead><tr><th>Nama</th><th>Divisi</th><th>Jumlah Hadir</th></tr></thead>
    <tbody>
      <?php if (!$rekap): ?>
        <tr><td colspan="3">Belum ada data.</td></tr>
      <?php else: foreach ($rekap as $r): ?>
        <tr>
          <td><?= e($r['nama_lengkap']) ?></td>
          <td><?= e($r['divisi'] ?: '-') ?></td>
          <td><strong><?= (int) $r['jumlah_hadir'] ?></strong></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>

<h2 class="section-title">Riwayat Kehadiran</h2>
<div class="table-wrap">
  <table>
    <thead><tr><th>Tanggal</th><th>Jam Masuk</th><th>Nama</th><th>Divisi</th><th>Status</th></tr></thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="5">Belum ada kehadiran pada periode ini.</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <td><?= e(format_tanggal($r['tanggal'])) ?></td>
          <td><?= e(substr($r['jam_masuk'], 0, 5)) ?> WIB</td>
          <td><?= e($r['nama_lengkap']) ?></td>
          <td><?= e($r['divisi'] ?: '-') ?></td>
          <td><span class="tag tag-active"><?= e($r['status']) ?></span></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
