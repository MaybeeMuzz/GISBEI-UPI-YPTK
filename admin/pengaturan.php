<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('manage_settings');
$pageTitle = 'Pengaturan';

$fields = [
    'referral_code' => 'Kode Referral OA iKISI',
    'event_code'    => 'Kode Event Kampus',
    'wa_pr'         => 'WhatsApp PR (format 62xxxxxxxxxx)',
    'wa_event'      => 'WhatsApp Event (format 62xxxxxxxxxx)',
    'wa_research'   => 'WhatsApp Research (format 62xxxxxxxxxx)',
    'gmail'         => 'Email Resmi (Gmail)',
    'instagram'     => 'Link Instagram',
    'tiktok'        => 'Link TikTok',
    'youtube'       => 'Link YouTube',
    'lynk_url'      => 'Link Default Lynk.id',
    'groq_api_key'  => 'API Key Groq',
    'groq_model'    => 'Model Groq',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    if ($action === 'regen_secret') {
        set_setting('qr_secret', bin2hex(random_bytes(32)));
        flash('Kunci QR absensi diperbarui. Token lama otomatis tidak berlaku.');
        redirect('admin/pengaturan.php');
    }
    foreach ($fields as $key => $label) {
        if (isset($_POST[$key])) {
            $val = trim($_POST[$key]);
            set_setting($key, $val);
        }
    }
    flash('Pengaturan berhasil disimpan.');
    redirect('admin/pengaturan.php');
}

include __DIR__ . '/includes/header.php';
?>
<form method="post">
  <?= csrf_field() ?>
  <div class="grid-2">
    <div class="form-card">
      <h3>Panduan OA &amp; Kontak</h3>
      <label>Kode Referral OA iKISI</label>
      <input type="text" name="referral_code" value="<?= e(setting('referral_code')) ?>">
      <label>Kode Event Kampus</label>
      <input type="text" name="event_code" value="<?= e(setting('event_code')) ?>">
      <label>WhatsApp PR (OA &amp; Event)</label>
      <input type="text" name="wa_pr" value="<?= e(setting('wa_pr')) ?>" placeholder="628xxxxxxxxxx">
      <label>WhatsApp Event</label>
      <input type="text" name="wa_event" value="<?= e(setting('wa_event')) ?>" placeholder="628xxxxxxxxxx">
      <label>WhatsApp Research</label>
      <input type="text" name="wa_research" value="<?= e(setting('wa_research')) ?>" placeholder="628xxxxxxxxxx">
      <label>Email Resmi (Gmail)</label>
      <input type="email" name="gmail" value="<?= e(setting('gmail')) ?>">
      <label>Link Default Lynk.id</label>
      <input type="url" name="lynk_url" value="<?= e(setting('lynk_url')) ?>">
    </div>
    <div class="form-card">
      <h3>Media Sosial &amp; AI</h3>
      <label>Link Instagram</label>
      <input type="url" name="instagram" value="<?= e(setting('instagram')) ?>">
      <label>Link TikTok</label>
      <input type="url" name="tiktok" value="<?= e(setting('tiktok')) ?>">
      <label>Link YouTube</label>
      <input type="url" name="youtube" value="<?= e(setting('youtube')) ?>">
      <label>API Key Groq</label>
      <input type="text" name="groq_api_key" value="<?= e(setting('groq_api_key')) ?>" autocomplete="off">
      <p class="hint">Dapatkan API key gratis di <a href="https://console.groq.com/keys" target="_blank" rel="noopener">console.groq.com/keys</a>. Dipakai untuk perapian teks laporan kegiatan.</p>
      <label>Model Groq</label>
      <input type="text" name="groq_model" value="<?= e(setting('groq_model', 'llama-3.3-70b-versatile')) ?>">
    </div>
  </div>
  <div class="form-actions">
    <button class="btn btn-primary" type="submit">Simpan Pengaturan</button>
  </div>
</form>

<form method="post" class="mt-24" data-confirm="Perbarui kunci QR? Token QR yang sedang berjalan akan langsung tidak berlaku.">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="regen_secret">
  <button class="btn btn-ghost" type="submit">Perbarui Kunci QR Absensi</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
