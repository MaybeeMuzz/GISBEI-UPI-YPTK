  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <h4>GISBEI UPI YPTK Padang</h4>
          <p>Galeri Investasi Syariah Bursa Efek Indonesia<br>Universitas Putra Indonesia "YPTK" Padang</p>
          <p class="small">Mitra Sekuritas: iKISI Sekuritas. Konten situs ini bersifat edukasi, bukan nasihat investasi.</p>
        </div>
        <div>
          <h4>Tautan</h4>
          <p>
            <a href="<?= url('kegiatan.php') ?>">Kegiatan</a><br>
            <a href="<?= url('edukasi.php') ?>">Edukasi</a><br>
            <a href="<?= url('market-outlook.php') ?>">Market Outlook</a><br>
            <a href="<?= url('panduan-oa.php') ?>">Panduan OA</a><br>
            <a href="<?= url('emiten.php') ?>">Data Emiten</a>
          </p>
        </div>
        <div>
          <h4>Media Sosial</h4>
          <p>
            <a href="<?= e(setting('instagram', '#')) ?>" target="_blank" rel="noopener">Instagram @gisbei_upiyptk_padang</a><br>
            <a href="<?= e(setting('tiktok', '#')) ?>" target="_blank" rel="noopener">TikTok @gisbeiupiyptk.pdg</a>
            <?php if (setting('youtube') !== ''): ?><br><a href="<?= e(setting('youtube')) ?>" target="_blank" rel="noopener">YouTube Resmi GISBEI</a><?php endif; ?>
          </p>
        </div>
        <div>
          <h4>Kontak</h4>
          <p>
            Email: <a href="mailto:<?= e(setting('gmail', 'gisbei.upiyptk@gmail.com')) ?>"><?= e(setting('gmail', 'gisbei.upiyptk@gmail.com')) ?></a><br>
            WA OA &amp; Event: <a href="https://wa.me/<?= e(preg_replace('/\D/', '', setting('wa_pr', ''))) ?>" target="_blank" rel="noopener">Hubungi PR</a><br>
            WA Riset: <a href="https://wa.me/<?= e(preg_replace('/\D/', '', setting('wa_research', ''))) ?>" target="_blank" rel="noopener">Hubungi Research</a>
          </p>
        </div>
      </div>
      <div class="footer-bottom">
        &copy; <?= date('Y') ?> GISBEI UPI YPTK Padang. Seluruh hak cipta dilindungi.
      </div>
    </div>
  </footer>
  <script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
