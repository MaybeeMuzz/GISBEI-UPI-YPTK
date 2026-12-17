<?php
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Panduan OA iKISI';
$referral = setting('referral_code', 'BQ37586');
$eventCode = setting('event_code', $referral);
$panduanRaw = setting('panduan_oa', '');
$panduan = str_replace('{{KODE_REFERRAL}}', $referral, $panduanRaw);
$waPr = preg_replace('/\D/', '', setting('wa_pr', ''));
include __DIR__ . '/includes/header.php';
?>
<section class="page-head">
  <div class="container">
    <h1>Panduan Pembukaan Rekening Efek (OA)</h1>
    <p>Pembukaan rekening efek syariah melalui aplikasi iKISI Sekuritas, mitra resmi GISBEI UPI YPTK Padang.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="split">
      <div>
        <h2 class="section-title">Kode Referral Resmi</h2>
        <p class="section-sub">Gunakan kode berikut saat mendaftar agar pendaftaran tercatat melalui GISBEI UPI YPTK Padang.</p>
        <div class="referral-box">
          <div>Kode Referral</div>
          <div class="code"><?= e($referral) ?></div>
          <div>
            <button type="button" class="btn" data-copy="<?= e($referral) ?>">Salin Kode Referral</button>
          </div>
          <?php if ($eventCode !== ''): ?>
            <p style="margin:16px 0 0;font-size:.9rem;">Kode Event Kampus: <strong><?= e($eventCode) ?></strong>
              <button type="button" class="btn btn-sm" data-copy="<?= e($eventCode) ?>" style="margin-left:6px;">Salin</button>
            </p>
          <?php endif; ?>
        </div>
        <p class="referral-note mt-16">
          <?= $panduan !== '' ? nl2br(e($panduan)) : 'Gunakan kode referral di atas saat mengisi formulir pendaftaran iKISI.' ?>
        </p>
      </div>

      <div>
        <div class="card">
          <h3>Yang Perlu Disiapkan</h3>
          <ul style="padding-left:18px;margin:8px 0;color:var(--muted);">
            <li>e-KTP asli</li>
            <li>Rekening bank pribadi (bukan e-wallet)</li>
            <li>NPWP (opsional, bila ada; NPWP 16 digit sama dengan NIK)</li>
            <li>Untuk pelajar/mahasiswa atau ibu rumah tangga: data &amp; foto e-KTP orang tua/pasangan sebagai pemilik manfaat</li>
          </ul>
        </div>
        <div class="card mt-16">
          <h3>Unduh Aplikasi iKISI</h3>
          <p><a class="btn btn-sm btn-block" href="https://bit.ly/iKISI-Android" target="_blank" rel="noopener">Android (Play Store)</a></p>
          <p class="mt-16"><a class="btn btn-sm btn-block" href="https://bit.ly/iKISI-IOS" target="_blank" rel="noopener">iPhone (App Store)</a></p>
          <p class="mt-16"><a class="btn btn-sm btn-block btn-outline" href="https://accounts.kisi.co.id/webreg" target="_blank" rel="noopener">Daftar via Web (Chrome)</a></p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <h2 class="section-title">Langkah Pembukaan Akun</h2>
    <p class="section-sub">Ikuti langkah berikut secara berurutan melalui aplikasi iKISI.</p>
    <div class="steps">
      <div class="step">
        <h3>Daftar Akun iKISI</h3>
        <p>Buka aplikasi atau tautan web registrasi, lalu pilih <strong>Daftar</strong>. Isi nama awal, nama akhir sesuai KTP, email aktif, nomor telepon, serta <strong>Kode Referral <span style="color:var(--terracotta);"><?= e($referral) ?></span></strong>. Anda akan menerima email berisi username dan password.</p>
      </div>
      <div class="step">
        <h3>Masuk dan Pilih Jenis Akun</h3>
        <p>Login dengan kredensial dari email. Pilih <strong>Akun Syariah</strong> (tanpa minimum deposit, bertransaksi khusus saham syariah sesuai Fatwa DSN-MUI). Setujui disclaimer pembukaan akun.</p>
      </div>
      <div class="step">
        <h3>Verifikasi Kartu Identitas (OCR)</h3>
        <p>Ambil foto e-KTP dengan posisi <strong>landscape</strong>. Sistem membaca data otomatis. Isi nama ibu kandung. Bank RDN untuk akun syariah adalah <strong>CIMB Niaga</strong> (otomatis).</p>
      </div>
      <div class="step">
        <h3>Isi Data Diri dan Alamat</h3>
        <p>Lengkapi jenis kelamin, status pernikahan, agama, pendidikan, serta alamat identitas (sesuai KTP) dan alamat domisili. NPWP terisi otomatis dari NIK bila tersedia.</p>
      </div>
      <div class="step">
        <h3>Data Pekerjaan &amp; Keuangan</h3>
        <p>Pilih pekerjaan sesuai kondisi. Bagi mahasiswa/ibu rumah tangga, sumber penghasilan utama otomatis orang tua/pasangan. Siapkan data pemilik manfaat (ayah/ibu/pasangan yang bekerja).</p>
      </div>
      <div class="step">
        <h3>Data Bank Pribadi &amp; Pemilik Manfaat</h3>
        <p>Isi nomor rekening bank pribadi sesuai nama nasabah. Untuk mahasiswa/ibu rumah tangga, lengkapi data pemilik manfaat beserta foto e-KTP.</p>
      </div>
      <div class="step">
        <h3>Profil Risiko &amp; Latar Belakang Investasi</h3>
        <p>Jawab pertanyaan profil risiko sesuai kondisi Anda. Pastikan <strong>Kode Event Kampus</strong> terisi <strong><?= e($eventCode) ?></strong> dan <strong>Kode Referral</strong> terisi <strong><?= e($referral) ?></strong>.</p>
      </div>
      <div class="step">
        <h3>Lampiran: Swafoto &amp; Tanda Tangan</h3>
        <p>Ambil swafoto tanpa masker, topi, atau kacamata. Tanda tangan harus sesuai dengan e-KTP. Lengkapi bagian TIN &amp; FATCA bila diperlukan.</p>
      </div>
      <div class="step">
        <h3>Verifikasi &amp; Status Akun</h3>
        <p>Setelah pengajuan berhasil, cek status di menu <strong>Profil &gt; Status Akun</strong>. Proses verifikasi memerlukan estimasi minimal 2 hari kerja bursa (paling lambat 5 hari kerja bursa). Informasi lanjutan dikirim melalui email.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card">
      <h3>Butuh Bantuan?</h3>
      <p>Jika akun ditolak atau mengalami kendala saat pembukaan rekening, hubungi kami:</p>
      <p class="footer-actions">
        <?php if ($waPr !== ''): ?>
          <a class="btn" href="https://wa.me/<?= e($waPr) ?>" target="_blank" rel="noopener">WhatsApp PR GISBEI</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="mailto:<?= e(setting('gmail', 'gisbei.upiyptk@gmail.com')) ?>">Email GISBEI</a>
        <a class="btn btn-ghost" href="https://wa.me/628151881911" target="_blank" rel="noopener">Call Center iKISI</a>
      </p>
      <p class="referral-note mt-16">Call Center iKISI: +62 815-1881-911 (WhatsApp) atau cc@kisi.co.id, jam kerja bursa Senin&ndash;Jumat 08.30&ndash;17.00 WIB.</p>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
