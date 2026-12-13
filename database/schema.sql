-- ============================================================================
-- database/schema.sql
-- CSDL Hệ thống Rạp Chiếu Phim Mini - CineMini (Đề tài LTW08)
-- CSDL: rap_chieu_phim_mini | Bảng mã: utf8mb4 | Collation: utf8mb4_unicode_ci
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS rap_chieu_phim_mini;
CREATE DATABASE rap_chieu_phim_mini
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE rap_chieu_phim_mini;

-- 1. Thể loại phim
CREATE TABLE the_loai (
  id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten   VARCHAR(100) NOT NULL,
  slug  VARCHAR(100) NOT NULL UNIQUE,
  mo_ta TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Phim (Thực thể chính)
CREATE TABLE phim (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  the_loai_id     INT UNSIGNED NOT NULL,
  ten             VARCHAR(200) NOT NULL,
  dao_dien        VARCHAR(120) NOT NULL,
  dien_vien       VARCHAR(255) NULL,
  thoi_luong      SMALLINT UNSIGNED NOT NULL CHECK (thoi_luong BETWEEN 15 AND 360),
  do_tuoi         ENUM('P', 'K', 'T13', 'T16', 'T18') NOT NULL DEFAULT 'P',
  ngay_khoi_chieu DATE NOT NULL,
  poster          VARCHAR(500) NULL,
  mo_ta           TEXT NULL,
  trang_thai      ENUM('dang_chieu', 'sap_chieu', 'ngung_chieu') NOT NULL DEFAULT 'dang_chieu',
  ngay_tao        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (the_loai_id) REFERENCES the_loai(id),
  INDEX idx_phim_tl_tt (the_loai_id, trang_thai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Quan hệ n - n Phim - Thể loại phụ (chuẩn hóa 3NF)
CREATE TABLE phim_the_loai (
  phim_id     INT UNSIGNED NOT NULL,
  the_loai_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (phim_id, the_loai_id),
  FOREIGN KEY (phim_id) REFERENCES phim(id) ON DELETE CASCADE,
  FOREIGN KEY (the_loai_id) REFERENCES the_loai(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Người dùng
CREATE TABLE nguoi_dung (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email         VARCHAR(150) NOT NULL UNIQUE,
  ho_ten        VARCHAR(100) NOT NULL,
  mat_khau      VARCHAR(255) NOT NULL,
  vai_tro       ENUM('quan_tri', 'nhan_vien_soat_ve', 'khach_hang') NOT NULL DEFAULT 'khach_hang',
  so_dien_thoai VARCHAR(20) NULL,
  ngay_tao      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Phòng chiếu
CREATE TABLE phong_chieu (
  id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten      VARCHAR(100) NOT NULL,
  so_hang  TINYINT UNSIGNED NOT NULL DEFAULT 8 CHECK (so_hang BETWEEN 1 AND 26),
  so_cot   TINYINT UNSIGNED NOT NULL DEFAULT 10 CHECK (so_cot BETWEEN 1 AND 20),
  mo_ta    VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Hạng vé
CREATE TABLE hang_ve (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ten         VARCHAR(60) NOT NULL,
  ma_mau      VARCHAR(20) NOT NULL DEFAULT '#0284c7',
  gia_phu_thu INT UNSIGNED NOT NULL DEFAULT 0,
  mo_ta       VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Ghế ngồi theo sơ đồ phòng
CREATE TABLE ghe (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  phong_chieu_id INT UNSIGNED NOT NULL,
  hang_ve_id     INT UNSIGNED NOT NULL,
  hang_chu       CHAR(2) NOT NULL,
  so_cot         TINYINT UNSIGNED NOT NULL,
  ma_ghe         VARCHAR(10) NOT NULL,
  UNIQUE KEY uq_phong_hang_cot (phong_chieu_id, hang_chu, so_cot),
  FOREIGN KEY (phong_chieu_id) REFERENCES phong_chieu(id) ON DELETE CASCADE,
  FOREIGN KEY (hang_ve_id) REFERENCES hang_ve(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Suất chiếu
CREATE TABLE suat_chieu (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  phim_id        INT UNSIGNED NOT NULL,
  phong_chieu_id INT UNSIGNED NOT NULL,
  bat_dau        DATETIME NOT NULL,
  ket_thuc       DATETIME NOT NULL,
  gia_co_ban     INT UNSIGNED NOT NULL DEFAULT 45000 CHECK (gia_co_ban >= 0),
  trang_thai     ENUM('dang_mo', 'tam_dung', 'da_ket_thuc') NOT NULL DEFAULT 'dang_mo',
  FOREIGN KEY (phim_id) REFERENCES phim(id) ON DELETE RESTRICT,
  FOREIGN KEY (phong_chieu_id) REFERENCES phong_chieu(id) ON DELETE RESTRICT,
  INDEX idx_suat_bat_dau (bat_dau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Giữ ghế tạm thời 10 phút
CREATE TABLE giu_ghe (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  suat_chieu_id INT UNSIGNED NOT NULL,
  ghe_id        INT UNSIGNED NOT NULL,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  het_han       DATETIME NOT NULL,
  UNIQUE KEY uq_giu_ghe_suat_ghe (suat_chieu_id, ghe_id),
  INDEX idx_giu_ghe_het_han (het_han),
  FOREIGN KEY (suat_chieu_id) REFERENCES suat_chieu(id) ON DELETE CASCADE,
  FOREIGN KEY (ghe_id) REFERENCES ghe(id) ON DELETE CASCADE,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Đơn đặt vé
CREATE TABLE don_ve (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  suat_chieu_id INT UNSIGNED NOT NULL,
  ma_don        VARCHAR(30) NOT NULL UNIQUE,
  tong_tien     INT UNSIGNED NOT NULL DEFAULT 0,
  phuong_thuc   ENUM('vietqr', 'gia_lap_online', 'tai_quay') NOT NULL DEFAULT 'vietqr',
  trang_thai    ENUM('cho_thanh_toan', 'da_thanh_toan', 'da_huy') NOT NULL DEFAULT 'da_thanh_toan',
  ngay_dat      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE RESTRICT,
  FOREIGN KEY (suat_chieu_id) REFERENCES suat_chieu(id) ON DELETE RESTRICT,
  INDEX idx_don_ve_nd (nguoi_dung_id, ngay_dat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Vé điện tử QR (mỗi ghế 1 vé)
CREATE TABLE ve (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  don_ve_id     INT UNSIGNED NOT NULL,
  suat_chieu_id INT UNSIGNED NOT NULL,
  ghe_id        INT UNSIGNED NOT NULL,
  nguoi_dung_id INT UNSIGNED NOT NULL,
  ma_ve         CHAR(32) NOT NULL UNIQUE,
  gia_ve        INT UNSIGNED NOT NULL DEFAULT 0,
  da_soat_luc   DATETIME NULL,
  nguoi_soat_id INT UNSIGNED NULL,
  UNIQUE KEY uq_ve_suat_ghe (suat_chieu_id, ghe_id),
  FOREIGN KEY (don_ve_id) REFERENCES don_ve(id) ON DELETE CASCADE,
  FOREIGN KEY (suat_chieu_id) REFERENCES suat_chieu(id) ON DELETE RESTRICT,
  FOREIGN KEY (ghe_id) REFERENCES ghe(id) ON DELETE RESTRICT,
  FOREIGN KEY (nguoi_dung_id) REFERENCES nguoi_dung(id) ON DELETE RESTRICT,
  FOREIGN KEY (nguoi_soat_id) REFERENCES nguoi_dung(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 12. Lịch sử soát vé tại cửa
CREATE TABLE luot_soat_ve (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ve_id         INT UNSIGNED NULL,
  suat_chieu_id INT UNSIGNED NOT NULL,
  ma_ve_nhap    VARCHAR(64) NOT NULL,
  nhan_vien_id  INT UNSIGNED NOT NULL,
  ket_qua       ENUM('hop_le', 'da_dung', 'sai_suat', 'khong_ton_tai') NOT NULL,
  ghi_chu       VARCHAR(255) NULL,
  thoi_gian     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ve_id) REFERENCES ve(id) ON DELETE SET NULL,
  FOREIGN KEY (suat_chieu_id) REFERENCES suat_chieu(id) ON DELETE CASCADE,
  FOREIGN KEY (nhan_vien_id) REFERENCES nguoi_dung(id) ON DELETE RESTRICT,
  INDEX idx_soat_thoi_gian (thoi_gian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 13. Chống đoán mật khẩu (Chương 7)
CREATE TABLE dang_nhap_sai (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email     VARCHAR(150) NOT NULL,
  ip        VARCHAR(45) NOT NULL,
  thoi_gian DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_dns_email_tg (email, thoi_gian)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
