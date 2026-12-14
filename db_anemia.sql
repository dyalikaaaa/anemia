-- =============================================================================
-- Basis Data: db_anemia
-- Proyek   : Pemodelan dan Implementasi Basis Data Berbasis MySQL untuk
--            Pengelolaan Data Parameter Darah dan Riwayat Diagnosis Anemia
-- Catatan  : Seluruh data sampel merupakan data simulasi untuk keperluan akademik.
-- =============================================================================

CREATE DATABASE IF NOT EXISTS db_anemia
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_anemia;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS riwayat_diagnosis;
DROP TABLE IF EXISTS pemeriksaan_darah;
DROP TABLE IF EXISTS pasien;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- 1. Tabel users
-- -----------------------------------------------------------------------------
CREATE TABLE users (
  id_user        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama_lengkap   VARCHAR(100) NOT NULL,
  username       VARCHAR(50)  NOT NULL,
  password       VARCHAR(255) NOT NULL,
  role           ENUM('admin','tenaga_kesehatan') NOT NULL DEFAULT 'tenaga_kesehatan',
  status_aktif   TINYINT(1)   NOT NULL DEFAULT 1,
  created_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_user),
  UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 2. Tabel pasien
-- -----------------------------------------------------------------------------
CREATE TABLE pasien (
  id_pasien        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  no_rekam_medis   VARCHAR(20)  NOT NULL,
  nama_pasien      VARCHAR(100) NOT NULL,
  jenis_kelamin    ENUM('L','P') NOT NULL,
  tanggal_lahir    DATE         NOT NULL,
  status_kehamilan TINYINT(1)   NOT NULL DEFAULT 0,
  alamat           TEXT         NULL,
  no_telepon       VARCHAR(15)  NULL,
  created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pasien),
  UNIQUE KEY uq_pasien_no_rm (no_rekam_medis),
  KEY idx_pasien_nama (nama_pasien)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 3. Tabel pemeriksaan_darah
-- -----------------------------------------------------------------------------
CREATE TABLE pemeriksaan_darah (
  id_pemeriksaan      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pasien           INT UNSIGNED NOT NULL,
  id_user             INT UNSIGNED NOT NULL,
  tanggal_pemeriksaan DATE         NOT NULL,
  hemoglobin          DECIMAL(4,1) NOT NULL,
  hematokrit          DECIMAL(4,1) NOT NULL,
  mcv                 DECIMAL(5,1) NOT NULL,
  mch                 DECIMAL(4,1) NOT NULL,
  mchc                DECIMAL(4,1) NOT NULL,
  created_at          TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_pemeriksaan),
  KEY idx_periksa_tanggal (tanggal_pemeriksaan),
  CONSTRAINT fk_periksa_pasien FOREIGN KEY (id_pasien)
    REFERENCES pasien (id_pasien) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_periksa_user FOREIGN KEY (id_user)
    REFERENCES users (id_user) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- 4. Tabel riwayat_diagnosis
-- -----------------------------------------------------------------------------
CREATE TABLE riwayat_diagnosis (
  id_diagnosis      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pemeriksaan    INT UNSIGNED NOT NULL,
  id_user           INT UNSIGNED NOT NULL,
  tanggal_diagnosis DATE         NOT NULL,
  jenis_anemia      ENUM('Tidak anemia','Mikrositik hipokrom','Normositik normokrom','Makrositik','Lainnya') NOT NULL,
  tingkat_keparahan ENUM('Tidak ada','Ringan','Sedang','Berat') NOT NULL,
  keterangan        TEXT         NULL,
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_diagnosis),
  CONSTRAINT fk_dx_periksa FOREIGN KEY (id_pemeriksaan)
    REFERENCES pemeriksaan_darah (id_pemeriksaan) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_dx_user FOREIGN KEY (id_user)
    REFERENCES users (id_user) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Data Awal dan Sampel Simulasi Akademik
-- Kata sandi default:
--   admin  -> admin123
--   nakes1 -> nakes123
--   nakes2 -> nakes123
-- -----------------------------------------------------------------------------
INSERT INTO users (nama_lengkap, username, password, role, status_aktif) VALUES
('Administrator Sistem', 'admin',  '$2y$10$3.000xyU/.66FxzLVDhXAevvN17Uwqq7TcgoGibyZ/DivPhPGUArW', 'admin', 1),
('Nakes Contoh Satu',    'nakes1', '$2y$10$EKT/amdBWv6hAYFJ.EC7auaY10JJnJ0MRhqhANxMnylHo4U5v2USy', 'tenaga_kesehatan', 1),
('Nakes Contoh Dua',     'nakes2', '$2y$10$EKT/amdBWv6hAYFJ.EC7auaY10JJnJ0MRhqhANxMnylHo4U5v2USy', 'tenaga_kesehatan', 1);

INSERT INTO pasien (no_rekam_medis, nama_pasien, jenis_kelamin, tanggal_lahir, status_kehamilan, alamat, no_telepon) VALUES
('RM-2026-001', 'Siti Rahmawati', 'P', '1999-03-14', 0, 'Kendari', '081200000001'),
('RM-2026-002', 'Ahmad Fauzi',    'L', '1985-07-02', 0, 'Kendari', '081200000002'),
('RM-2026-003', 'Dewi Lestari',   'P', '1994-11-21', 1, 'Konawe',  '081200000003'),
('RM-2026-004', 'Budi Santoso',   'L', '1972-01-30', 0, 'Kendari', '081200000004'),
('RM-2026-005', 'Rina Marlina',   'P', '2001-05-09', 0, 'Baubau',  '081200000005');

INSERT INTO pemeriksaan_darah (id_pasien, id_user, tanggal_pemeriksaan, hemoglobin, hematokrit, mcv, mch, mchc) VALUES
(1, 2, '2026-09-02',  9.8, 31.0,  72.5, 22.8, 31.5),
(1, 2, '2026-10-14', 11.4, 34.5,  78.0, 25.9, 33.0),
(2, 3, '2026-09-10', 14.6, 43.0,  90.2, 30.5, 34.0),
(3, 2, '2026-09-18', 10.2, 32.5,  85.0, 28.0, 31.4),
(4, 3, '2026-10-05', 11.9, 37.0, 102.5, 34.5, 32.2),
(5, 2, '2026-10-20', 12.6, 38.0,  88.0, 29.5, 33.2),
(3, 3, '2026-11-10', 10.9, 33.8,  86.0, 28.5, 32.0);

INSERT INTO riwayat_diagnosis (id_pemeriksaan, id_user, tanggal_diagnosis, jenis_anemia, tingkat_keparahan, keterangan) VALUES
(1, 2, '2026-09-02', 'Mikrositik hipokrom',  'Sedang',    'Data simulasi: perlu pemantauan lanjutan'),
(2, 2, '2026-10-14', 'Mikrositik hipokrom',  'Ringan',    'Data simulasi: nilai membaik dibanding sebelumnya'),
(3, 3, '2026-09-10', 'Tidak anemia',         'Tidak ada', 'Data simulasi: dalam batas normal'),
(4, 2, '2026-09-18', 'Normositik normokrom', 'Ringan',    'Data simulasi: pasien dalam kondisi hamil'),
(5, 3, '2026-10-05', 'Makrositik',           'Ringan',    'Data simulasi');
