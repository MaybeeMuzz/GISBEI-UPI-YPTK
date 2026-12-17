<?php
require_once __DIR__ . '/../includes/config.php';
$user = require_capability('show_qr');
$pageTitle = 'Layar QR Absensi';
include __DIR__ . '/includes/header.php';
?>
<div class="qr-screen">
  <h2>Pindai QR untuk Absensi</h2>
  <p class="muted">QR berganti otomatis setiap 30 detik. Anggota harus sudah masuk ke akunnya.</p>
  <div id="qrbox"></div>
  <div class="countdown" id="countdown">30</div>
  <div class="small muted">detik tersisa sebelum QR berganti</div>
  <div class="qr-url" id="qrurl"></div>
  <div id="qrerror" class="alert alert-error" style="display:none;"></div>
  <p class="small muted mt-16">Halaman ini untuk komputer/layar galeri. Jangan tinggalkan terbuka tanpa pengawasan.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
(function () {
  var box = document.getElementById('qrbox');
  var countdownEl = document.getElementById('countdown');
  var urlEl = document.getElementById('qrurl');
  var errEl = document.getElementById('qrerror');
  var qr = null;
  var currentSlot = null;
  var remaining = 30;
  var apiUrl = <?= json_encode(url('api/generate_qr.php')) ?>;

  function renderQr(text) {
    box.innerHTML = '';
    if (window.QRCode) {
      qr = new QRCode(box, { text: text, width: 260, height: 260, correctLevel: QRCode.CorrectLevel.M });
    } else {
      // Fallback bila CDN gagal dimuat.
      box.innerHTML = '<p style="max-width:260px;word-break:break-all;">' + text + '</p>';
    }
  }

  function fetchToken() {
    fetch(apiUrl, { credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (!data || !data.token) {
          throw new Error((data && data.error) || 'Gagal memuat token.');
        }
        errEl.style.display = 'none';
        if (data.slot !== currentSlot) {
          currentSlot = data.slot;
          renderQr(data.url);
          urlEl.textContent = data.url;
        }
        remaining = data.expires_in;
        countdownEl.textContent = remaining;
      })
      .catch(function (e) {
        errEl.style.display = 'block';
        errEl.textContent = 'Gagal memuat QR: ' + e.message;
      });
  }

  fetchToken();
  setInterval(fetchToken, 2000);
  setInterval(function () {
    if (remaining > 0) {
      remaining -= 1;
      countdownEl.textContent = Math.max(0, remaining);
    }
  }, 1000);
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
