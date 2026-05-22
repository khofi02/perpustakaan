-- ============================================================
--  DATABASE: perpustakaan
--  Stack   : Laravel + MySQL
--  Dibuat  : Untuk project portfolio web perpustakaan
-- ============================================================

CREATE DATABASE IF NOT EXISTS perpustakaan
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE perpustakaan;

-- ------------------------------------------------------------
-- 1. USERS
--    Satu tabel untuk admin & peminjam, dibedakan lewat kolom role
-- ------------------------------------------------------------
CREATE TABLE users (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama            VARCHAR(100)    NOT NULL,
  email           VARCHAR(150)    NOT NULL UNIQUE,
  password        VARCHAR(255)    NOT NULL,           -- bcrypt via Laravel
  role            ENUM('admin','peminjam') NOT NULL DEFAULT 'peminjam',
  no_hp           VARCHAR(20)     NULL,
  alamat          TEXT            NULL,
  foto_profil     VARCHAR(255)    NULL,               -- path ke file
  email_verified_at TIMESTAMP     NULL,               -- untuk verifikasi email Laravel
  remember_token  VARCHAR(100)    NULL,
  is_aktif        TINYINT(1)      NOT NULL DEFAULT 1, -- 0 = dinonaktifkan admin
  created_at      TIMESTAMP       NULL,
  updated_at      TIMESTAMP       NULL,
  PRIMARY KEY (id),
  INDEX idx_users_role (role),
  INDEX idx_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- 2. KATEGORI
--    Referensi genre / kategori buku
-- ------------------------------------------------------------
CREATE TABLE kategori (
  id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(100)    NOT NULL UNIQUE,
  deskripsi   TEXT            NULL,
  created_at  TIMESTAMP       NULL,
  updated_at  TIMESTAMP       NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- 3. PENULIS
--    Referensi data penulis buku
-- ------------------------------------------------------------
CREATE TABLE penulis (
  id          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  nama        VARCHAR(150)    NOT NULL,
  biografi    TEXT            NULL,
  created_at  TIMESTAMP       NULL,
  updated_at  TIMESTAMP       NULL,
  PRIMARY KEY (id),
  INDEX idx_penulis_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- 4. BUKU
--    Data buku lengkap; relasi ke kategori & penulis
-- ------------------------------------------------------------
CREATE TABLE buku (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul           VARCHAR(255)    NOT NULL,
  isbn            VARCHAR(20)     NULL UNIQUE,
  penulis_id      INT UNSIGNED    NOT NULL,
  kategori_id     INT UNSIGNED    NOT NULL,
  penerbit        VARCHAR(150)    NULL,
  tahun_terbit    YEAR            NULL,
  deskripsi       TEXT            NULL,
  cover           VARCHAR(255)    NULL,               -- path file cover
  stok_total      INT UNSIGNED    NOT NULL DEFAULT 1, -- total eksemplar
  stok_tersedia   INT UNSIGNED    NOT NULL DEFAULT 1, -- stok yg bisa dipinjam
  lokasi_rak      VARCHAR(50)     NULL,               -- misal: "A-12"
  created_at      TIMESTAMP       NULL,
  updated_at      TIMESTAMP       NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (penulis_id)  REFERENCES penulis(id)  ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_buku_judul     (judul),
  INDEX idx_buku_kategori  (kategori_id),
  INDEX idx_buku_penulis   (penulis_id),
  INDEX idx_buku_tahun     (tahun_terbit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------
-- 5. PEMINJAMAN
--    Tabel utama transaksi; denda dihitung dari selisih tanggal
-- ------------------------------------------------------------
CREATE TABLE peminjaman (
  id                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode_pinjam         VARCHAR(20)     NOT NULL UNIQUE,  -- misal: PJM-20240521-001
  user_id             BIGINT UNSIGNED NOT NULL,
  buku_id             BIGINT UNSIGNED NOT NULL,
  tgl_pinjam          DATE            NULL,              -- diisi saat admin approve
  tgl_kembali         DATE            NULL,              -- deadline pengembalian
  tgl_aktual_kembali  DATE            NULL,              -- kapan beneran dikembalikan
  status              ENUM(
                        'menunggu',     -- pengajuan baru dari peminjam
                        'dipinjam',     -- sudah diapprove & sedang dipinjam
                        'dikembalikan', -- sudah dikembalikan
                        'ditolak'       -- ditolak admin
                      ) NOT NULL DEFAULT 'menunggu',
  denda               DECIMAL(10,2)   NOT NULL DEFAULT 0.00, -- rupiah, dihitung saat dikembalikan
  catatan_peminjam    TEXT            NULL,              -- alasan / pesan dari peminjam
  catatan_admin       TEXT            NULL,              -- alasan tolak / catatan admin
  diproses_oleh       BIGINT UNSIGNED NULL,              -- id admin yang approve/tolak
  created_at          TIMESTAMP       NULL,
  updated_at          TIMESTAMP       NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id)        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (buku_id)        REFERENCES buku(id)  ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (diproses_oleh)  REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
  INDEX idx_peminjaman_user    (user_id),
  INDEX idx_peminjaman_buku    (buku_id),
  INDEX idx_peminjaman_status  (status),
  INDEX idx_peminjaman_tgl     (tgl_kembali)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  SEED DATA — data awal biar langsung bisa dicoba
-- ============================================================

-- Kategori
INSERT INTO kategori (nama, deskripsi, created_at, updated_at) VALUES
  ('Fiksi',         'Novel, cerpen, dan karya fiksi umum',         NOW(), NOW()),
  ('Non-Fiksi',     'Biografi, esai, dan karya non-fiksi',         NOW(), NOW()),
  ('Sains & Teknologi', 'Buku ilmu pengetahuan dan teknologi',     NOW(), NOW()),
  ('Sejarah',       'Buku bertema sejarah lokal maupun dunia',     NOW(), NOW()),
  ('Pendidikan',    'Buku teks dan referensi akademik',            NOW(), NOW());

-- Penulis
INSERT INTO penulis (nama, created_at, updated_at) VALUES
  ('Pramoedya Ananta Toer', NOW(), NOW()),
  ('Andrea Hirata',         NOW(), NOW()),
  ('Tere Liye',             NOW(), NOW()),
  ('Habiburrahman El Shirazy', NOW(), NOW());

-- Admin default (password: "password" — ganti setelah deploy!)
-- Hash bcrypt dari "password" (Laravel default)
INSERT INTO users (nama, email, password, role, email_verified_at, created_at, updated_at) VALUES
  ('Administrator', 'admin@perpustakaan.test',
   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
   'admin', NOW(), NOW(), NOW());
