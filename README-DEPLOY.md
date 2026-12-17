# Panduan Deploy - Portal Web GISBEI UPI YPTK Padang

Website ini memakai **PHP + MySQL** dan dirancang untuk hosting gratis **InfinityFree**.

## 1. Siapkan Database di InfinityFree

1. Daftar/masuk di https://dash.infinityfree.com
2. Buat akun hosting dan pilih domain gratis (mis. `gisbeiupiytk.infinityfreeapp.com`).
3. Buka menu **MySQL Databases** di Control Panel.
4. Buat database baru. Catat:
   - **Host** (mis. `sqlXXX.infinityfree.com`)
   - **Nama database** (mis. `if0_XXXXXXXX_gisbei`)
   - **Username**
   - **Password**
5. Buka **phpMyAdmin** untuk database tersebut, lalu impor file `install.sql` (tab Import).

## 2. Unggah File ke Hosting

Unggah semua file project ke folder `htdocs` melalui **File Manager** InfinityFree atau **FTP** (FileZilla). Struktur folder harus seperti ini:

```text
htdocs/
  index.php
  panduan-oa.php
  emiten.php
  ... (file PHP lainnya)
  includes/
  admin/
  anggota/
  api/
  assets/
  uploads/
  install.sql
  setup.php
```

## 3. Isi Kredensial Database

Edit file `includes/config.php` (langsung di File Manager atau sebelum unggah):

```php
define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_NAME', 'if0_XXXXXXXX_gisbei');
define('DB_USER', 'if0_XXXXXXXX');
define('DB_PASS', 'password_database_anda');
```

Biarkan `BASE_URL` kosong bila website di root domain. Isi `/namafolder` bila di subfolder.

## 4. Jalankan Setup Awal

1. Buka `https://domain-anda/setup.php`.
2. Isi nama, email, dan password **Super Admin**.
3. Setelah berhasil, **hapus file `setup.php`** dari server.
4. Masuk melalui `https://domain-anda/login.php`.

## 5. Atur Pengaturan Situs

Setelah login sebagai Super Admin, buka menu **Pengaturan**:

- **Kode Referral OA iKISI** dan **Kode Event Kampus** (contoh awal: `BQ37586`).
- Nomor WhatsApp PR, Event, dan Research (format `628xxxxxxxxxx`).
- Email resmi, Instagram, TikTok, YouTube.
- Link Lynk.id.
- **API Key Groq** (gratis di https://console.groq.com/keys) untuk perapian teks laporan kegiatan.
- Model Groq (default `llama-3.3-70b-versatile`).

## 6. Akun & Hak Akses

- Anggota mendaftar di `daftar.php`. Status awal **pending**.
- Super Admin, HR, atau Direktur menyetujui di menu **Kelola Anggota**.
- Beri peran **Admin Divisi** + divisi (PR, HR, CM, Research, Market Analyst) sesuai kebutuhan.
- Setiap peran hanya melihat menu sesuai hak aksesnya.

## 7. Absensi QR 30 Detik

- HR/Super Admin membuka menu **Layar QR Absensi** di komputer galeri.
- QR berganti otomatis setiap 30 detik.
- Anggota yang sudah login memindai QR -> halaman `anggota/absen.php` mencatat kehadiran.
- Rekap dan ekspor CSV ada di menu **Rekap Kehadiran**.

## 8. Laporan Kegiatan + AI + PDF

- Anggota membuat laporan di menu **Laporan Saya**, mengunggah beberapa foto.
- Teks dirapikan otomatis via Groq API (bila API key diisi).
- HR meninjau dan menyetujui di menu **Review Laporan**.
- Klik **Lihat / PDF** lalu **Cetak / Simpan PDF** (gunakan fitur print browser).

## Catatan Keamanan

- Ganti password Super Admin secara berkala.
- Hapus `setup.php` setelah selesai.
- Jangan bagikan `includes/config.php` (berisi kredensial database).
- Folder `uploads/` dilindungi `.htaccess` agar tidak mengeksekusi skrip.
