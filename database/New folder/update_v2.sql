-- database/update_v2.sql
-- Untuk yang SUDAH meng-import loomy.sql versi sebelumnya (data tidak hilang). Jalankan SEKALI di phpMyAdmin tab SQL.
USE loomy;
ALTER TABLE users ADD COLUMN telepon VARCHAR(20) NULL AFTER email, ADD COLUMN jabatan VARCHAR(80) NULL AFTER telepon;
ALTER TABLE jadwal ADD COLUMN kelas ENUM('Semua','TK A','TK B') NOT NULL DEFAULT 'Semua' AFTER jenis;
CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token_hash CHAR(64) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
-- password demo diganti (password lama 'guru123' terdeteksi bocor oleh Google Password Manager)
UPDATE users SET password='$2b$10$9sDg/k4qSV715rHl.cK4AOr6MPmk8ggoyBxJhyq6wBIHH7hL02EKm', telepon='081234567890', jabatan='Guru Kelas TK A' WHERE email='siti@tkceria.sch.id';
UPDATE users SET password='$2b$10$W/fW/AXJjjAz44bZrjL/ruapxaAW7MR6mtlbIn3GHM2VF/21ioHKy', telepon='081298765432', jabatan='Operator Sekolah' WHERE email='andi@tkceria.sch.id';
