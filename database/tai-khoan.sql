-- ============================================================================
-- database/tai-khoan.sql
-- Tài khoản MySQL phân quyền tối thiểu (Least Privilege) cho CineMini
-- ============================================================================
CREATE USER IF NOT EXISTS 'cinemini_app'@'localhost'
  IDENTIFIED BY 'thay-bang-mat-khau-manh-2026';

GRANT SELECT, INSERT, UPDATE, DELETE
  ON rap_chieu_phim_mini.* TO 'cinemini_app'@'localhost';

FLUSH PRIVILEGES;
