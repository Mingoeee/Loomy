-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 11:08 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `loomy`
--

-- --------------------------------------------------------

--
-- Table structure for table `angka_item`
--

CREATE TABLE `angka_item` (
  `id` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `kata` varchar(60) NOT NULL,
  `gambar` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `angka_item`
--

INSERT INTO `angka_item` (`id`, `urutan`, `kata`, `gambar`) VALUES
(1, 1, 'Vas', 'gambar/vas.jpeg'),
(2, 2, 'Kucing', 'gambar/kucing.jpeg'),
(3, 3, 'Donat', 'gambar/donat.jpeg'),
(4, 4, 'Bola', 'gambar/bola.jpeg'),
(5, 5, 'Topi', 'gambar/topi.jpeg'),
(6, 6, 'Apel', 'gambar/apel.jpeg'),
(7, 7, 'Pisang', 'gambar/pisang.jpeg'),
(8, 8, 'Ikan', 'gambar/ikan.jpeg'),
(9, 9, 'Mobil', 'gambar/mobil.jpeg'),
(10, 10, 'Jambu', 'gambar/jambu.jpeg'),
(11, 11, 'Wortel', 'gambar/wortel.jpeg'),
(12, 12, 'Celana', 'gambar/celana.jpeg'),
(13, 13, 'Nanas', 'gambar/nanas.jpeg'),
(14, 14, 'Zebra', 'gambar/zebra.jpeg'),
(15, 15, 'Sapi', 'gambar/sapi.jpeg'),
(16, 16, 'Foto', 'gambar/foto.jpeg'),
(17, 17, 'Apel', 'gambar/apel.jpeg'),
(18, 18, 'Gajah', 'gambar/gajah.jpeg'),
(19, 19, 'Yoyo', 'gambar/yoyo.jpeg'),
(20, 20, 'Uang', 'gambar/uang.jpeg'),
(21, 21, 'Rusa', 'gambar/rusa.jpeg'),
(22, 22, 'Obor', 'gambar/obor.jpeg'),
(23, 23, 'Lumba', 'gambar/lumba.jpeg'),
(24, 24, 'Elang', 'gambar/elang.jpeg'),
(25, 25, 'Harimau', 'gambar/harimau.jpeg'),
(26, 26, 'Xilofon', 'gambar/xilofon.jpeg'),
(27, 27, 'Qur\'an', 'gambar/qur\'an.jpeg'),
(28, 28, 'Bola', 'gambar/bola.jpeg'),
(29, 29, 'Donat', 'gambar/donat.jpeg'),
(30, 30, 'Pisang', 'gambar/pisang.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `hasil_kuis`
--

CREATE TABLE `hasil_kuis` (
  `id` int(11) NOT NULL,
  `murid_id` int(11) NOT NULL,
  `jadwal_id` int(11) NOT NULL,
  `guru_id` int(11) DEFAULT NULL,
  `nilai` tinyint(3) UNSIGNED NOT NULL,
  `status_koreksi` enum('belum','sudah') NOT NULL DEFAULT 'belum',
  `catatan` text DEFAULT NULL,
  `dikerjakan_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hasil_kuis`
--

INSERT INTO `hasil_kuis` (`id`, `murid_id`, `jadwal_id`, `guru_id`, `nilai`, `status_koreksi`, `catatan`, `dikerjakan_at`) VALUES
(1, 9, 4, 1, 100, 'sudah', NULL, '2026-11-30 09:05:00'),
(2, 10, 4, 1, 90, 'sudah', NULL, '2026-11-30 09:08:00'),
(3, 7, 4, 1, 70, 'sudah', NULL, '2026-11-30 09:10:00'),
(4, 5, 4, NULL, 60, 'belum', NULL, '2026-11-30 09:12:00'),
(5, 1, 4, NULL, 50, 'belum', NULL, '2026-11-30 09:15:00'),
(6, 4, 4, NULL, 80, 'belum', NULL, '2026-12-21 17:22:38'),
(7, 9, 10, NULL, 100, 'belum', NULL, '2026-12-23 13:55:09');

-- --------------------------------------------------------

--
-- Table structure for table `huruf_item`
--

CREATE TABLE `huruf_item` (
  `id` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `huruf` varchar(4) NOT NULL,
  `kata` varchar(60) NOT NULL,
  `gambar` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `huruf_item`
--

INSERT INTO `huruf_item` (`id`, `urutan`, `huruf`, `kata`, `gambar`) VALUES
(1, 1, 'A', 'Apel', 'gambar/apel.jpeg'),
(2, 2, 'B', 'Bola', 'gambar/bola.jpeg'),
(3, 3, 'C', 'Celana', 'gambar/celana.jpeg'),
(4, 4, 'D', 'Donat', 'gambar/donat.jpeg'),
(5, 5, 'E', 'Elang', 'gambar/elang.jpeg'),
(6, 6, 'F', 'Foto', 'gambar/foto.jpeg'),
(7, 7, 'G', 'Gajah', 'gambar/gajah.jpeg'),
(8, 8, 'H', 'Harimau', 'gambar/harimau.jpeg'),
(9, 9, 'I', 'Ikan', 'gambar/ikan.jpeg'),
(10, 10, 'J', 'Jambu', 'gambar/jambu.jpeg'),
(11, 11, 'K', 'Kucing', 'gambar/kucing.jpeg'),
(12, 12, 'L', 'Lumba', 'gambar/lumba.jpeg'),
(13, 13, 'M', 'Mobil', 'gambar/mobil.jpeg'),
(14, 14, 'N', 'Nanas', 'gambar/nanas.jpeg'),
(15, 15, 'O', 'Obor', 'gambar/obor.jpeg'),
(16, 16, 'P', 'Pisang', 'gambar/pisang.jpeg'),
(17, 17, 'Q', 'Qur\'an', 'gambar/qur\'an.jpeg'),
(18, 18, 'R', 'Rusa', 'gambar/rusa.jpeg'),
(19, 19, 'S', 'Sapi', 'gambar/sapi.jpeg'),
(20, 20, 'T', 'Topi', 'gambar/topi.jpeg'),
(21, 21, 'U', 'Uang', 'gambar/uang.jpeg'),
(22, 22, 'V', 'Vas', 'gambar/vas.jpeg'),
(23, 23, 'W', 'Wortel', 'gambar/wortel.jpeg'),
(24, 24, 'X', 'Xilofon', 'gambar/xilofon.jpeg'),
(25, 25, 'Y', 'Yoyo', 'gambar/yoyo.jpeg'),
(26, 26, 'Z', 'Zebra', 'gambar/zebra.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` int(11) NOT NULL,
  `judul` varchar(120) NOT NULL,
  `jenis` enum('belajar','kuis') NOT NULL,
  `kelas` enum('Semua','TK A','TK B') NOT NULL DEFAULT 'Semua',
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `judul`, `jenis`, `kelas`, `tanggal`, `jam_mulai`, `jam_selesai`, `created_at`) VALUES
(1, 'Belajar Huruf', 'belajar', 'Semua', '2026-11-30', '08:00:00', '08:30:00', '2026-12-02 14:02:47'),
(2, 'Belajar Angka', 'belajar', 'Semua', '2026-12-02', '09:00:00', '09:30:00', '2026-12-02 14:02:47'),
(3, 'Belajar Warna', 'belajar', 'Semua', '2026-12-04', '08:00:00', '08:30:00', '2026-12-02 14:02:47'),
(4, 'Kuis Huruf, Angka dan Warna', 'kuis', 'Semua', '2026-12-07', '09:00:00', '09:30:00', '2026-12-02 14:02:47'),
(5, 'Belajar Warna', 'belajar', 'Semua', '2026-12-08', '08:00:00', '08:30:00', '2026-12-02 14:02:47'),
(6, 'Belajar Angka', 'belajar', 'Semua', '2026-12-09', '09:00:00', '09:30:00', '2026-12-02 14:02:47'),
(7, 'Belajar Huruf', 'belajar', 'Semua', '2026-12-11', '08:00:00', '08:30:00', '2026-12-02 14:02:47'),
(8, 'Kuis Ulang', 'kuis', 'Semua', '2026-12-14', '09:00:00', '09:30:00', '2026-12-02 14:02:47'),
(9, 'Kuis Angka', 'kuis', 'Semua', '2026-12-23', '09:00:00', '09:30:00', '2026-12-21 17:50:16'),
(10, 'Huruf A - Z', 'kuis', 'TK B', '2026-12-23', '14:00:00', '14:20:00', '2026-12-23 13:52:44'),
(11, 'Huruf A - Z', 'belajar', 'Semua', '2026-12-24', '14:00:00', '14:30:00', '2026-12-23 13:55:50');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_kuis`
--

CREATE TABLE `jawaban_kuis` (
  `id` int(11) NOT NULL,
  `hasil_id` int(11) NOT NULL,
  `soal_id` int(11) NOT NULL,
  `jawaban` char(1) NOT NULL,
  `benar` tinyint(1) NOT NULL,
  `percobaan` tinyint(3) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jawaban_kuis`
--

INSERT INTO `jawaban_kuis` (`id`, `hasil_id`, `soal_id`, `jawaban`, `benar`, `percobaan`) VALUES
(1, 1, 1, 'B', 1, 1),
(2, 1, 2, 'B', 1, 1),
(3, 1, 3, 'B', 1, 1),
(4, 1, 4, 'A', 1, 1),
(5, 1, 5, 'C', 1, 1),
(8, 4, 1, 'B', 1, 1),
(9, 4, 2, 'A', 0, 2),
(10, 4, 3, 'B', 1, 1),
(11, 4, 4, 'B', 0, 3),
(12, 4, 5, 'C', 1, 1),
(13, 6, 1, 'B', 1, 1),
(14, 6, 2, 'B', 1, 1),
(15, 6, 3, 'B', 1, 1),
(16, 6, 4, 'B', 0, 5),
(17, 6, 5, 'C', 1, 1),
(18, 7, 11, 'C', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int(11) NOT NULL,
  `kategori` enum('huruf','angka','warna') NOT NULL,
  `judul` varchar(120) NOT NULL,
  `konten` text NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `audio` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--

INSERT INTO `materi` (`id`, `kategori`, `judul`, `konten`, `gambar`, `audio`, `created_at`) VALUES
(1, 'huruf', 'Huruf A - Z', 'A B C D E F G H I J K L M N O P Q R S T U V W X Y Z', NULL, NULL, '2026-12-02 14:02:47'),
(3, 'angka', 'Angka 1 - 30', '1 2 3 4 5 6 7 8 9 10 11 12 13 14 15 16 17 18 19 20 21 22 23 24 25 26 27 28 29 30', NULL, NULL, '2026-12-02 14:02:47'),
(5, 'warna', 'Warna Dasar', 'Hitam Merah Hijau Oranye Ungu Biru Kuning Putih MerahMuda Cokelat Abu-abu BiruMuda HijauMuda Emas Perak Krem Marun Tosca', NULL, NULL, '2026-12-02 14:02:47');

-- --------------------------------------------------------

--
-- Table structure for table `murid`
--

CREATE TABLE `murid` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` enum('TK A','TK B') NOT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `murid`
--

INSERT INTO `murid` (`id`, `nama`, `kelas`, `tanggal_lahir`, `created_at`) VALUES
(1, 'Cakra Bintang', 'TK B', '2021-08-11', '2026-12-02 14:02:47'),
(2, 'Jingga Ayu', 'TK A', '2021-03-30', '2026-12-02 14:02:47'),
(3, 'Bramantio', 'TK B', '2021-03-20', '2026-12-02 14:02:47'),
(4, 'Anindia Cantika', 'TK A', '2021-10-18', '2026-12-02 14:02:47'),
(5, 'Dion Pangestu', 'TK A', '2021-08-08', '2026-12-02 14:02:47'),
(6, 'Rajadin Adapati', 'TK B', '2021-08-30', '2026-12-02 14:02:47'),
(7, 'Mita Ajeng', 'TK B', '2021-11-20', '2026-12-02 14:02:47'),
(8, 'Yunabi Chintya', 'TK A', '2021-10-18', '2026-12-02 14:02:47'),
(9, 'Arkananta Waradana', 'TK B', '2021-05-02', '2026-12-02 14:02:47'),
(10, 'Sekar Narendra', 'TK A', '2021-12-09', '2026-12-02 14:02:47'),
(11, 'Rahmadanil', 'TK B', '2020-12-23', '2026-12-23 13:47:18');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id` int(11) NOT NULL,
  `jadwal_id` int(11) NOT NULL,
  `materi_id` int(11) DEFAULT NULL,
  `pertanyaan` text NOT NULL,
  `tampilan` varchar(60) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `pilihan_a` varchar(150) NOT NULL,
  `pilihan_b` varchar(150) NOT NULL,
  `pilihan_c` varchar(150) NOT NULL,
  `jawaban_benar` enum('A','B','C') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id`, `jadwal_id`, `materi_id`, `pertanyaan`, `tampilan`, `gambar`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `jawaban_benar`) VALUES
(1, 4, 3, 'Menghitung benda: 🍎🍎🍎 ada berapa?', '🍎🍎🍎', NULL, '2', '3', '4', 'B'),
(2, 4, 1, 'Huruf pertama dari kata \"Bola\"?', '⚽', NULL, 'A', 'B', 'C', 'B'),
(3, 4, 5, 'Warna apakah ini? 🟥', '#ff0000', NULL, 'Biru', 'Merah', 'Hijau', 'B'),
(4, 4, NULL, 'Angka berapa ini? 5', '5', NULL, '5', '6', '4', 'A'),
(5, 4, NULL, 'Huruf apakah ini? G', 'G', NULL, 'E', 'F', 'G', 'C'),
(6, 8, 5, 'Warna daun apa? 🌿', '🌿', NULL, 'Hijau', 'Ungu', 'Merah', 'A'),
(7, 8, 3, 'Menghitung benda: ⭐⭐⭐⭐ ada berapa?', '⭐⭐⭐⭐', NULL, '3', '5', '4', 'C'),
(8, 8, 1, 'Huruf pertama dari kata \"Apel\"?', '🍎', NULL, 'A', 'P', 'E', 'A'),
(9, 8, NULL, 'Warna pisang matang? 🍌', '🍌', NULL, 'Kuning', 'Biru', 'Ungu', 'A'),
(10, 8, 3, 'Angka setelah 2 adalah?', '2', NULL, '1', '4', '3', 'C'),
(11, 10, 1, 'Huruf apakah ini?', NULL, 'uploads/gambar/dc6d825843002f91.jpg', 'K', 'L', 'P', 'C');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `jabatan` varchar(80) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('guru','operator') NOT NULL,
  `layout_ukuran` enum('normal','besar') NOT NULL DEFAULT 'normal',
  `layout_tema` enum('peach','mint','sky') NOT NULL DEFAULT 'peach',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `telepon`, `jabatan`, `password`, `role`, `layout_ukuran`, `layout_tema`, `created_at`) VALUES
(1, 'Bu Siti', 'siti@tkceria.sch.id', '081234567890', 'Guru Kelas TK A', '$2b$10$9sDg/k4qSV715rHl.cK4AOr6MPmk8ggoyBxJhyq6wBIHH7hL02EKm', 'guru', 'normal', 'peach', '2026-12-02 14:02:47'),
(2, 'Pak Andi', 'andi@tkceria.sch.id', '081298765432', 'Operator Sekolah', '$2b$10$W/fW/AXJjjAz44bZrjL/ruapxaAW7MR6mtlbIn3GHM2VF/21ioHKy', 'operator', 'normal', 'peach', '2026-12-02 14:02:47');

-- --------------------------------------------------------

--
-- Table structure for table `warna_item`
--

CREATE TABLE `warna_item` (
  `id` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `kata` varchar(40) NOT NULL,
  `warna` varchar(7) NOT NULL,
  `tepi` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warna_item`
--

INSERT INTO `warna_item` (`id`, `urutan`, `kata`, `warna`, `tepi`) VALUES
(1, 1, 'Hitam', '#2b3335', '#161b1c'),
(2, 2, 'Merah', '#ff5252', '#c13a3a'),
(3, 3, 'Hijau', '#26a69a', '#0b6b60'),
(4, 4, 'Oranye', '#ffa726', '#f4511e'),
(5, 5, 'Ungu', '#ab47bc', '#6a1b9a'),
(6, 6, 'Biru', '#42a5f5', '#1565c0'),
(7, 7, 'Kuning', '#ffeb3b', '#e0b800'),
(8, 8, 'Putih', '#ffffff', '#b9b9b9'),
(9, 9, 'Merah Muda', '#f8a5c2', '#d9567f'),
(10, 10, 'Cokelat', '#8d5a3b', '#5a3720'),
(11, 11, 'Abu-abu', '#9e9e9e', '#6b6b6b'),
(12, 12, 'Biru Muda', '#81d4fa', '#2b9bd6'),
(13, 13, 'Hijau Muda', '#9ccc65', '#5f8f2a'),
(14, 14, 'Emas', '#d4af37', '#9a7b17'),
(15, 15, 'Perak', '#c0c0c0', '#8a8a8a'),
(16, 16, 'Krem', '#f5e6c4', '#cdb98a'),
(17, 17, 'Marun', '#800020', '#4d0013'),
(18, 18, 'Tosca', '#1de9d6', '#0aa89a');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `angka_item`
--
ALTER TABLE `angka_item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_urutan` (`urutan`);

--
-- Indexes for table `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `murid_id` (`murid_id`),
  ADD KEY `jadwal_id` (`jadwal_id`),
  ADD KEY `guru_id` (`guru_id`);

--
-- Indexes for table `huruf_item`
--
ALTER TABLE `huruf_item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_urutan` (`urutan`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jawaban_kuis`
--
ALTER TABLE `jawaban_kuis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_id` (`hasil_id`),
  ADD KEY `soal_id` (`soal_id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `murid`
--
ALTER TABLE `murid`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwal_id` (`jadwal_id`),
  ADD KEY `materi_id` (`materi_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `warna_item`
--
ALTER TABLE `warna_item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_urutan` (`urutan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `angka_item`
--
ALTER TABLE `angka_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `huruf_item`
--
ALTER TABLE `huruf_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `jawaban_kuis`
--
ALTER TABLE `jawaban_kuis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `murid`
--
ALTER TABLE `murid`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `warna_item`
--
ALTER TABLE `warna_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  ADD CONSTRAINT `hasil_kuis_ibfk_1` FOREIGN KEY (`murid_id`) REFERENCES `murid` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_kuis_ibfk_2` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `hasil_kuis_ibfk_3` FOREIGN KEY (`guru_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `jawaban_kuis`
--
ALTER TABLE `jawaban_kuis`
  ADD CONSTRAINT `jawaban_kuis_ibfk_1` FOREIGN KEY (`hasil_id`) REFERENCES `hasil_kuis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_kuis_ibfk_2` FOREIGN KEY (`soal_id`) REFERENCES `soal` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `soal_ibfk_1` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `soal_ibfk_2` FOREIGN KEY (`materi_id`) REFERENCES `materi` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
