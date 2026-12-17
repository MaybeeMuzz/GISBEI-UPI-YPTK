<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Data Emiten';

$sektorId = isset($_GET['sektor']) ? (int) $_GET['sektor'] : 0;
$subId = isset($_GET['sub']) ? (int) $_GET['sub'] : 0;
$q = trim($_GET['q'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;

$where = [];
$params = [];
if ($sektorId > 0) { $where[] = 'e.sektor_id = ?'; $params[] = $sektorId; }
if ($subId > 0) { $where[] = 'e.sub_sektor_id = ?'; $params[] = $subId; }
if ($q !== '') { $where[] = '(e.kode_emiten LIKE ? OR e.nama_emiten LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM emiten e $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$sql = "SELECT e.*, s.nama_sektor, ss.nama_sub_sektor, ss.link_lynk_id AS sub_lynk, s.link_lynk_id AS sektor_lynk
        FROM emiten e
        LEFT JOIN sektor s ON s.id = e.sektor_id
        LEFT JOIN sub_sektor ss ON ss.id = e.sub_sektor_id
        $whereSql
        ORDER BY e.kode_emiten ASC LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$sektors = $pdo->query('SELECT * FROM sektor ORDER BY nama_sektor')->fetchAll();
$subs = $pdo->query('SELECT * FROM sub_sektor ORDER BY nama_sub_sektor')->fetchAll();
$waResearch = preg_replace('/\D/', '', setting('wa_research', ''));
$lynkDefault = setting('lynk_url', '');
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Katalog Emiten IDX</h1>
    <p>Daftar kode dan nama perusahaan per sektor/sub-sektor. Beli Laporan Tahunan via Lynk.id atau konsultasi dengan Divisi Research.</p>
  </div>
</section>
<section class="section">
  <div class="container">
    <form method="get" class="filter-bar">
      <input type="text" name="q" placeholder="Cari kode atau nama emiten..." value="<?= e($q) ?>">
      <select name="sektor" onchange="this.form.submit()">
        <option value="0">Semua Sektor</option>
        <?php foreach ($sektors as $s): ?>
          <option value="<?= (int) $s['id'] ?>" <?= $sektorId === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['nama_sektor']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="sub">
        <option value="0">Semua Sub-Sektor</option>
        <?php foreach ($subs as $ss): ?>
          <option value="<?= (int) $ss['id'] ?>" <?= $subId === (int) $ss['id'] ? 'selected' : '' ?>><?= e($ss['nama_sub_sektor']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-sm">Terapkan</button>
      <?php if ($q !== '' || $sektorId || $subId): ?>
        <a class="btn btn-sm btn-ghost" href="<?= url('emiten.php') ?>">Reset</a>
      <?php endif; ?>
    </form>

    <p class="muted small">Menampilkan <?= count($rows) ?> dari <?= $total ?> emiten.</p>

    <?php if (!$rows): ?>
      <div class="empty">Tidak ada emiten yang cocok dengan filter.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Kode</th>
              <th>Nama Perusahaan</th>
              <th>Sektor</th>
              <th>Sub-Sektor</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <?php $lynk = $r['sub_lynk'] ?: ($r['sektor_lynk'] ?: $lynkDefault); ?>
              <tr>
                <td><strong><?= e($r['kode_emiten']) ?></strong></td>
                <td><?= e($r['nama_emiten']) ?></td>
                <td><?= e($r['nama_sektor'] ?: '-') ?></td>
                <td><?= e($r['nama_sub_sektor'] ?: '-') ?></td>
                <td>
                  <div class="table-actions">
                    <?php if ($lynk): ?>
                      <a class="btn btn-sm" href="<?= e($lynk) ?>" target="_blank" rel="noopener">Beli Laporan Tahunan</a>
                    <?php endif; ?>
                    <?php if ($waResearch !== ''): ?>
                      <a class="btn btn-sm btn-outline" target="_blank" rel="noopener"
                         href="https://wa.me/<?= e($waResearch) ?>?text=<?= rawurlencode('Halo Divisi Research GISBEI, saya ingin konsultasi mengenai saham ' . $r['kode_emiten'] . ' (' . $r['nama_emiten'] . ').') ?>">Konsultasi WA</a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if ($pages > 1): ?>
        <p class="mt-24 footer-actions">
          <?php for ($i = 1; $i <= $pages; $i++): ?>
            <?php
              $qs = $_GET;
              $qs['page'] = $i;
              $link = 'emiten.php?' . http_build_query($qs);
            ?>
            <a class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-ghost' ?>" href="<?= e(url($link)) ?>"><?= $i ?></a>
          <?php endfor; ?>
        </p>
      <?php endif; ?>
    <?php endif; ?>

    <div class="card mt-24">
      <h3>Catatan</h3>
      <p>Data emiten dikelola oleh Divisi Research. Harga saham tidak ditampilkan di katalog ini. Untuk laporan tahunan lengkap, gunakan tautan Lynk.id pada masing-masing sektor/emiten atau hubungi Divisi Research.</p>
      <?php if ($waResearch !== ''): ?>
        <p class="mt-16"><a class="btn" href="https://wa.me/<?= e($waResearch) ?>" target="_blank" rel="noopener">Konsultasi WA Research</a></p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
