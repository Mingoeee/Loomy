-- database/loomy.sql : skema + data contoh Loomy (MySQL / MariaDB)
-- Import lewat phpMyAdmin (tab Import) atau: mysql -u root < database/loomy.sql
CREATE DATABASE IF NOT EXISTS loomy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loomy;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS password_resets, jawaban_kuis, hasil_kuis, soal, materi, jadwal, murid, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  telepon VARCHAR(20) NULL,
  jabatan VARCHAR(80) NULL,
  password VARCHAR(255) NOT NULL,                       -- hash bcrypt
  role ENUM('guru','operator') NOT NULL,
  layout_ukuran ENUM('normal','besar') NOT NULL DEFAULT 'normal',
  layout_tema ENUM('peach','mint','sky') NOT NULL DEFAULT 'peach',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE murid (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kelas ENUM('TK A','TK B') NOT NULL,
  tanggal_lahir DATE NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE jadwal (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(120) NOT NULL,
  jenis ENUM('belajar','kuis') NOT NULL,
  kelas ENUM('Semua','TK A','TK B') NOT NULL DEFAULT 'Semua',
  tanggal DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE materi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori ENUM('huruf','angka','warna') NOT NULL,
  judul VARCHAR(120) NOT NULL,
  konten TEXT NOT NULL,
  gambar VARCHAR(255) NULL,
  audio VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE soal (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jadwal_id INT NOT NULL,
  materi_id INT NULL,
  pertanyaan TEXT NOT NULL,
  gambar VARCHAR(255) NULL,
  pilihan_a VARCHAR(150) NOT NULL,
  pilihan_b VARCHAR(150) NOT NULL,
  pilihan_c VARCHAR(150) NOT NULL,
  jawaban_benar ENUM('A','B','C') NOT NULL,
  FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE CASCADE,
  FOREIGN KEY (materi_id) REFERENCES materi(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE hasil_kuis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  murid_id INT NOT NULL,
  jadwal_id INT NOT NULL,
  guru_id INT NULL,
  nilai TINYINT UNSIGNED NOT NULL,
  status_koreksi ENUM('belum','sudah') NOT NULL DEFAULT 'belum',
  catatan TEXT NULL,
  dikerjakan_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (murid_id) REFERENCES murid(id) ON DELETE CASCADE,
  FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE CASCADE,
  FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
CREATE TABLE jawaban_kuis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hasil_id INT NOT NULL,
  soal_id INT NOT NULL,
  jawaban CHAR(1) NOT NULL,
  benar TINYINT(1) NOT NULL,
  FOREIGN KEY (hasil_id) REFERENCES hasil_kuis(id) ON DELETE CASCADE,
  FOREIGN KEY (soal_id) REFERENCES soal(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token_hash CHAR(64) NOT NULL UNIQUE,                  -- sha256 dari token yang dikirim ke email
  expires_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- data contoh ----------
-- akun: siti@tkceria.sch.id / Siti#Loomy2026 ; andi@tkceria.sch.id / Andi#Loomy2026
INSERT INTO users (nama,email,telepon,jabatan,password,role) VALUES
('Bu Siti','siti@tkceria.sch.id','081234567890','Guru Kelas TK A','$2b$10$9sDg/k4qSV715rHl.cK4AOr6MPmk8ggoyBxJhyq6wBIHH7hL02EKm','guru'),
('Pak Andi','andi@tkceria.sch.id','081298765432','Operator Sekolah','$2b$10$W/fW/AXJjjAz44bZrjL/ruapxaAW7MR6mtlbIn3GHM2VF/21ioHKy','operator');

INSERT INTO murid (nama,kelas,tanggal_lahir) VALUES
('Cakra Bintang','TK A','2021-08-11'),('Jingga Ayu','TK A','2021-03-30'),('Bramantio','TK B','2021-03-20'),
('Anindia Cantika','TK A','2021-10-18'),('Dion Pangestu','TK A','2021-08-08'),('Rajadin Adapati','TK B','2021-08-30'),
('Mita Ajeng','TK B','2021-11-20'),('Yunabi Chintya','TK A','2021-10-18'),('Arkananta Waradana','TK B','2021-05-02'),
('Sekar Narendra','TK A','2021-12-09');

SET @senin = DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY);
INSERT INTO jadwal (judul,jenis,tanggal,jam_mulai,jam_selesai) VALUES
('Belajar Huruf','belajar',DATE_ADD(@senin,INTERVAL 0 DAY),'08:00','08:30'),
('Belajar Angka','belajar',DATE_ADD(@senin,INTERVAL 2 DAY),'09:00','09:30'),
('Belajar Warna','belajar',DATE_ADD(@senin,INTERVAL 4 DAY),'08:00','08:30'),
('Kuis Huruf, Angka dan Warna','kuis',DATE_ADD(@senin,INTERVAL 7 DAY),'09:00','09:30'),
('Belajar Warna','belajar',DATE_ADD(@senin,INTERVAL 8 DAY),'08:00','08:30'),
('Belajar Angka','belajar',DATE_ADD(@senin,INTERVAL 9 DAY),'09:00','09:30'),
('Belajar Huruf','belajar',DATE_ADD(@senin,INTERVAL 11 DAY),'08:00','08:30'),
('Kuis Ulang','kuis',DATE_ADD(@senin,INTERVAL 14 DAY),'09:00','09:30');

INSERT INTO materi (kategori,judul,konten) VALUES
('huruf','Huruf A - D','A B C D'),('huruf','Huruf E - H','E F G H'),
('angka','Angka 1 - 4','1 2 3 4'),('angka','Angka 5 - 8','5 6 7 8'),
('warna','Warna Dasar','merah hijau biru'),('warna','Warna Lainnya','kuning ungu oranye');

INSERT INTO soal (jadwal_id,materi_id,pertanyaan,pilihan_a,pilihan_b,pilihan_c,jawaban_benar) VALUES
(4,3,'Menghitung benda: 🍎🍎🍎 ada berapa?','2','3','4','B'),
(4,1,'Huruf pertama dari kata "Bola"?','A','B','C','B'),
(4,5,'Warna apakah ini? 🟥','Biru','Merah','Hijau','B'),
(4,4,'Angka berapa ini? 5','5','6','4','A'),
(4,2,'Huruf apakah ini? G','E','F','G','C'),
(8,5,'Warna daun apa? 🌿','Hijau','Ungu','Merah','A'),
(8,3,'Menghitung benda: ⭐⭐⭐⭐ ada berapa?','3','5','4','C'),
(8,1,'Huruf pertama dari kata "Apel"?','A','P','E','A'),
(8,6,'Warna pisang matang? 🍌','Kuning','Biru','Ungu','A'),
(8,3,'Angka setelah 2 adalah?','1','4','3','C');

INSERT INTO hasil_kuis (murid_id,jadwal_id,guru_id,nilai,status_koreksi,dikerjakan_at) VALUES
(9,4,1,100,'sudah',TIMESTAMP(@senin,'09:05:00')),
(10,4,1,90,'sudah',TIMESTAMP(@senin,'09:08:00')),
(7,4,1,70,'sudah',TIMESTAMP(@senin,'09:10:00')),
(5,4,NULL,60,'belum',TIMESTAMP(@senin,'09:12:00')),
(1,4,NULL,50,'belum',TIMESTAMP(@senin,'09:15:00'));
