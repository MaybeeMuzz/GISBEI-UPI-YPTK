// GISBEI UPI Padang - main.js
(function () {
  // Mobile nav toggle
  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('.nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', nav.classList.contains('open'));
    });
    // close on link click (mobile)
    nav.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        nav.classList.remove('open');
      });
    });
  }

  // Active nav link based on current page
  const path = (location.pathname.split('/').pop() || 'index.html').toLowerCase();
  document.querySelectorAll('.nav a').forEach(function (a) {
    const href = (a.getAttribute('href') || '').toLowerCase();
    if (href === path || (path === '' && href === 'index.html')) {
      a.classList.add('active');
    }
  });

  // Copy referral code
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const code = btn.getAttribute('data-copy');
      const done = function () {
        const old = btn.textContent;
        btn.textContent = 'Tersalin!';
        setTimeout(function () { btn.textContent = old; }, 1500);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(done).catch(fallback);
      } else {
        fallback();
      }
      function fallback() {
        const ta = document.createElement('textarea');
        ta.value = code;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); done(); } catch (e) {}
        document.body.removeChild(ta);
      }
    });
  });

  // Simple contact form -> mailto fallback
  const form = document.getElementById('contact-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const name = form.querySelector('[name="nama"]').value.trim();
      const email = form.querySelector('[name="email"]').value.trim();
      const msg = form.querySelector('[name="pesan"]').value.trim();
      const subject = encodeURIComponent('Pesan dari website GISBEI UPI Padang - ' + name);
      const body = encodeURIComponent('Nama: ' + name + '\nEmail: ' + email + '\n\nPesan:\n' + msg);
      window.location.href = 'mailto:gisbei@upi.edu?subject=' + subject + '&body=' + body;
    });
  }

  // Dynamic content from data/content.json (managed via Decap CMS admin)
  function loadContent() {
    const kegiatanEl = document.getElementById('kegiatan-list');
    const edukasiEl = document.getElementById('edukasi-list');
    if (!kegiatanEl && !edukasiEl) return;
    fetch('data/content.json')
      .then(function (r) { return r.json(); })
      .then(function (data) {
        if (kegiatanEl && Array.isArray(data.kegiatan)) {
          kegiatanEl.innerHTML = data.kegiatan.map(function (k) {
            const link = k.link ? '<p class="mt-16"><a href="' + k.link + '" class="btn btn-green">Daftar</a></p>' : '';
            return '<div class="card"><h3>' + escapeHtml(k.title) + '</h3>' +
              '<p><strong>' + escapeHtml(k.date) + '</strong> &mdash; ' + escapeHtml(k.location) + '</p>' +
              '<p>' + escapeHtml(k.description) + '</p>' + link + '</div>';
          }).join('') || '<p>Belum ada kegiatan.</p>';
        }
        if (edukasiEl && Array.isArray(data.edukasi)) {
          edukasiEl.innerHTML = data.edukasi.map(function (e) {
            const link = e.link ? '<p class="mt-16"><a href="' + e.link + '" class="btn btn-green">Baca Selengkapnya</a></p>' : '';
            return '<div class="card"><div class="card-icon">📚</div><h3>' + escapeHtml(e.title) + '</h3>' +
              '<p>' + escapeHtml(e.summary) + '</p>' + link + '</div>';
          }).join('') || '<p>Belum ada materi.</p>';
        }
      })
      .catch(function () {
        if (kegiatanEl) kegiatanEl.innerHTML = '<p>Gagal memuat data kegiatan.</p>';
        if (edukasiEl) edukasiEl.innerHTML = '<p>Gagal memuat data edukasi.</p>';
      });
  }

  function escapeHtml(s) {
    return String(s == null ? '' : s)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  loadContent();
})();
