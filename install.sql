-- ============================================================
-- Database: Portal Web Terpadu GISBEI UPI YPTK Padang
-- Impor file ini melalui phpMyAdmin (InfinityFree) setelah membuat database.
-- ============================================================

SET NAMES utf8mb4;

-- 1. Pengguna & Divisi
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    no_wa VARCHAR(30),
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('anggota', 'admin_divisi', 'direktur', 'super_admin') DEFAULT 'anggota',
    divisi ENUM('PR', 'HR', 'CM', 'Research', 'Market Analyst') NULL,
    status ENUM('pending', 'active', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Pengaturan Global
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Edukasi & Market Outlook
CREATE TABLE IF NOT EXISTS edukasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(100),
    tipe_konten ENUM('pdf', 'video', 'artikel') NOT NULL,
    isi_singkat TEXT,
    file_url VARCHAR(255),
    video_url VARCHAR(255),
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS market_outlook (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    judul VARCHAR(200) NOT NULL,
    ringkasan TEXT,
    isi_lengkap LONGTEXT,
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Kegiatan / Event
CREATE TABLE IF NOT EXISTS kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    tanggal_event DATE,
    lokasi VARCHAR(150),
    deskripsi TEXT,
    banner_url VARCHAR(255),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Emiten & Katalog Laporan Tahunan
CREATE TABLE IF NOT EXISTS sektor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_sektor VARCHAR(150) NOT NULL,
    link_lynk_id VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sub_sektor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sektor_id INT NOT NULL,
    nama_sub_sektor VARCHAR(150) NOT NULL,
    link_lynk_id VARCHAR(255),
    FOREIGN KEY (sektor_id) REFERENCES sektor(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS emiten (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_emiten VARCHAR(10) UNIQUE NOT NULL,
    nama_emiten VARCHAR(200) NOT NULL,
    sektor_id INT,
    sub_sektor_id INT,
    FOREIGN KEY (sektor_id) REFERENCES sektor(id) ON DELETE SET NULL,
    FOREIGN KEY (sub_sektor_id) REFERENCES sub_sektor(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Absensi QR 30 Detik
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME NOT NULL,
    token_used VARCHAR(255),
    status VARCHAR(20) DEFAULT 'Hadir',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uniq_absen_harian (user_id, tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Laporan Kegiatan Anggota + AI
CREATE TABLE IF NOT EXISTS laporan_kegiatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    waktu_kegiatan DATETIME,
    deskripsi_mentah TEXT,
    hasil_ai LONGTEXT,
    status_review ENUM('diajukan', 'disetujui', 'revisi') DEFAULT 'diajukan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS laporan_foto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    laporan_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (laporan_id) REFERENCES laporan_kegiatan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- PENGATURAN AWAL (dapat diubah Super Admin di menu Pengaturan)
-- ============================================================
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('referral_code', 'BQ37586'),
('event_code', 'BQ37586'),
('wa_pr', '6281500000000'),
('wa_event', '6281500000000'),
('wa_research', '6281500000000'),
('gmail', 'gisbei.upiyptk@gmail.com'),
('instagram', 'https://www.instagram.com/gisbei_upiyptk_padang/'),
('tiktok', 'https://www.tiktok.com/@gisbeiupiyptk.pdg'),
('youtube', ''),
('lynk_url', 'https://lynk.id/'),
('groq_api_key', ''),
('groq_model', 'llama-3.3-70b-versatile'),
('qr_secret', ''),
('panduan_oa', 'Panduan lengkap pembukaan rekening efek syariah melalui aplikasi iKISI Sekuritas. Gunakan kode event dan kode referral {{KODE_REFERRAL}} agar pendaftaran tercatat melalui GISBEI UPI YPTK Padang.');

-- ============================================================
-- SEKTOR IDX-IC
-- ============================================================
INSERT IGNORE INTO sektor (id, nama_sektor, link_lynk_id) VALUES
(1, 'Energi', ''),
(2, 'Barang Baku', ''),
(3, 'Perindustrian', ''),
(4, 'Barang Konsumen Primer', ''),
(5, 'Barang Konsumen Non-Primer', ''),
(6, 'Kesehatan', ''),
(7, 'Keuangan', ''),
(8, 'Properti & Real Estat', ''),
(9, 'Teknologi', ''),
(10, 'Infrastruktur', ''),
(11, 'Transportasi & Logistik', '');

-- ============================================================
-- SUB-SEKTOR (contoh utama)
-- ============================================================
INSERT IGNORE INTO sub_sektor (id, sektor_id, nama_sub_sektor, link_lynk_id) VALUES
(1, 1, 'Batu Bara', ''),
(2, 1, 'Minyak & Gas Bumi', ''),
(3, 2, 'Logam & Mineral', ''),
(4, 2, 'Semen', ''),
(5, 2, 'Kimia', ''),
(6, 3, 'Barang Industri', ''),
(7, 3, 'Konstruksi & Teknik', ''),
(8, 4, 'Makanan & Minuman', ''),
(9, 4, 'Peternakan', ''),
(10, 4, 'Barang Konsumen', ''),
(11, 5, 'Otomotif', ''),
(12, 5, 'Ritel', ''),
(13, 5, 'Media & Hiburan', ''),
(14, 6, 'Fasilitas Kesehatan', ''),
(15, 6, 'Farmasi', ''),
(16, 7, 'Bank', ''),
(17, 7, 'Asuransi', ''),
(18, 7, 'Pembiayaan', ''),
(19, 8, 'Properti', ''),
(20, 9, 'Perangkat Lunak & Layanan TI', ''),
(21, 9, 'Perangkat Keras & Elektronik', ''),
(22, 10, 'Telekomunikasi', ''),
(23, 10, 'Utilitas', ''),
(24, 10, 'Energi Terbarukan', ''),
(25, 11, 'Logistik & Pengiriman', ''),
(26, 11, 'Transportasi', '');

-- ============================================================
-- CONTOH DATA EMITEN (lengkapi via menu Research / Import CSV)
-- ============================================================
INSERT IGNORE INTO emiten (kode_emiten, nama_emiten, sektor_id, sub_sektor_id) VALUES
('ADRO', 'Alamtri Resources Indonesia Tbk.', 1, 1),
('PTBA', 'Bukit Asam Tbk.', 1, 1),
('ITMG', 'Indo Tambangraya Megah Tbk.', 1, 1),
('ANTM', 'Aneka Tambang Tbk.', 2, 3),
('SMGR', 'Semen Indonesia (Persero) Tbk.', 2, 4),
('ICBP', 'Indofood CBP Sukses Makmur Tbk.', 4, 8),
('INDF', 'Indofood Sukses Makmur Tbk.', 4, 8),
('UNVR', 'Unilever Indonesia Tbk.', 4, 10),
('CPIN', 'Charoen Pokphand Indonesia Tbk.', 4, 9),
('ASII', 'Astra International Tbk.', 5, 11),
('MIKA', 'Mitra Keluarga Karyasehat Tbk.', 6, 14),
('BBCA', 'Bank Central Asia Tbk.', 7, 16),
('BBRI', 'Bank Rakyat Indonesia (Persero) Tbk.', 7, 16),
('BMRI', 'Bank Mandiri (Persero) Tbk.', 7, 16),
('BBNI', 'Bank Negara Indonesia (Persero) Tbk.', 7, 16),
('BRIS', 'Bank Syariah Indonesia Tbk.', 7, 16),
('TLKM', 'Telkom Indonesia (Persero) Tbk.', 10, 22),
('PGAS', 'Perusahaan Gas Negara Tbk.', 10, 23),
('GOTO', 'GoTo Gojek Tokopedia Tbk.', 9, 20),
('ASSR', 'Adi Sarana Armada Tbk.', 11, 26);
