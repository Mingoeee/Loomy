-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 08:04 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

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
(1, 9, 4, 1, 100, 'sudah', NULL, '2026-11-23 09:05:00'),
(2, 10, 4, 1, 90, 'sudah', NULL, '2026-11-23 09:08:00'),
(3, 7, 4, 1, 70, 'sudah', NULL, '2026-11-23 09:10:00'),
(4, 5, 4, NULL, 60, 'belum', NULL, '2026-11-23 09:12:00'),
(5, 1, 4, NULL, 50, 'belum', NULL, '2026-11-23 09:15:00');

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
(1, 'Belajar Huruf', 'belajar', 'Semua', '2026-11-23', '08:00:00', '08:30:00', '2026-11-27 14:12:27'),
(2, 'Belajar Angka', 'belajar', 'Semua', '2026-11-25', '09:00:00', '09:30:00', '2026-11-27 14:12:27'),
(3, 'Belajar Warna', 'belajar', 'Semua', '2026-11-27', '08:00:00', '08:30:00', '2026-11-27 14:12:27'),
(4, 'Kuis Huruf, Angka dan Warna', 'kuis', 'Semua', '2026-11-30', '09:00:00', '09:30:00', '2026-11-27 14:12:27'),
(5, 'Belajar Warna', 'belajar', 'Semua', '2026-12-01', '08:00:00', '08:30:00', '2026-11-27 14:12:27'),
(6, 'Belajar Angka', 'belajar', 'Semua', '2026-12-02', '09:00:00', '09:30:00', '2026-11-27 14:12:27'),
(7, 'Belajar Huruf', 'belajar', 'Semua', '2026-12-04', '08:00:00', '08:30:00', '2026-11-27 14:12:27'),
(8, 'Kuis Ulang', 'kuis', 'Semua', '2026-12-07', '09:00:00', '09:30:00', '2026-11-27 14:12:27');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_kuis`
--

CREATE TABLE `jawaban_kuis` (
  `id` int(11) NOT NULL,
  `hasil_id` int(11) NOT NULL,
  `soal_id` int(11) NOT NULL,
  `jawaban` char(1) NOT NULL,
  `benar` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 'huruf', 'Huruf A - D', 'A B C D', NULL, NULL, '2026-11-27 14:12:28'),
(2, 'huruf', 'Huruf E - H', 'E F G H', NULL, NULL, '2026-11-27 14:12:28'),
(3, 'angka', 'Angka 1 - 4', '1 2 3 4', NULL, NULL, '2026-11-27 14:12:28'),
(4, 'angka', 'Angka 5 - 8', '5 6 7 8', NULL, NULL, '2026-11-27 14:12:28'),
(5, 'warna', 'Warna Dasar', 'merah hijau biru', NULL, NULL, '2026-11-27 14:12:28'),
(6, 'warna', 'Warna Lainnya', 'kuning ungu oranye', NULL, NULL, '2026-11-27 14:12:28');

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
(1, 'Cakra Bintang', 'TK A', '2021-08-11', '2026-11-27 14:12:27'),
(2, 'Jingga Ayu', 'TK A', '2021-03-30', '2026-11-27 14:12:27'),
(3, 'Bramantio', 'TK B', '2021-03-20', '2026-11-27 14:12:27'),
(4, 'Anindia Cantika', 'TK A', '2021-10-18', '2026-11-27 14:12:27'),
(5, 'Dion Pangestu', 'TK A', '2021-08-08', '2026-11-27 14:12:27'),
(6, 'Rajadin Adapati', 'TK B', '2021-08-30', '2026-11-27 14:12:27'),
(7, 'Mita Ajeng', 'TK B', '2021-11-20', '2026-11-27 14:12:27'),
(8, 'Yunabi Chintya', 'TK A', '2021-10-18', '2026-11-27 14:12:27'),
(9, 'Arkananta Waradana', 'TK B', '2021-05-02', '2026-11-27 14:12:27'),
(10, 'Sekar Narendra', 'TK A', '2021-12-09', '2026-11-27 14:12:27'),
(11, 'Dita Pratiwi', 'TK B', '2021-02-14', '2026-11-27 14:35:41');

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
  `gambar` varchar(255) DEFAULT NULL,
  `pilihan_a` varchar(150) NOT NULL,
  `pilihan_b` varchar(150) NOT NULL,
  `pilihan_c` varchar(150) NOT NULL,
  `jawaban_benar` enum('A','B','C') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id`, `jadwal_id`, `materi_id`, `pertanyaan`, `gambar`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `jawaban_benar`) VALUES
(1, 4, 3, 'Menghitung benda: 🍎🍎🍎 ada berapa?', NULL, '2', '3', '4', 'B'),
(2, 4, 1, 'Huruf pertama dari kata \"Bola\"?', NULL, 'A', 'B', 'C', 'B'),
(3, 4, 5, 'Warna apakah ini? 🟥', NULL, 'Biru', 'Merah', 'Hijau', 'B'),
(4, 4, 4, 'Angka berapa ini? 5', NULL, '5', '6', '4', 'A'),
(5, 4, 2, 'Huruf apakah ini? G', NULL, 'E', 'F', 'G', 'C'),
(6, 8, 5, 'Warna daun apa? 🌿', NULL, 'Hijau', 'Ungu', 'Merah', 'A'),
(7, 8, 3, 'Menghitung benda: ⭐⭐⭐⭐ ada berapa?', NULL, '3', '5', '4', 'C'),
(8, 8, 1, 'Huruf pertama dari kata \"Apel\"?', NULL, 'A', 'P', 'E', 'A'),
(9, 8, 6, 'Warna pisang matang? 🍌', NULL, 'Kuning', 'Biru', 'Ungu', 'A'),
(10, 8, 3, 'Angka setelah 2 adalah?', NULL, '1', '4', '3', 'C');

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
(1, 'Bu Siti', 'siti@tkceria.sch.id', '081234567890', 'Guru Kelas TK A', '$2b$10$9sDg/k4qSV715rHl.cK4AOr6MPmk8ggoyBxJhyq6wBIHH7hL02EKm', 'guru', 'normal', 'peach', '2026-11-27 14:12:27'),
(2, 'Pak Andi', 'andi@tkceria.sch.id', '081298765432', 'Operator Sekolah', '$2b$10$W/fW/AXJjjAz44bZrjL/ruapxaAW7MR6mtlbIn3GHM2VF/21ioHKy', 'operator', 'normal', 'peach', '2026-11-27 14:12:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `murid_id` (`murid_id`),
  ADD KEY `jadwal_id` (`jadwal_id`),
  ADD KEY `guru_id` (`guru_id`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hasil_kuis`
--
ALTER TABLE `hasil_kuis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jawaban_kuis`
--
ALTER TABLE `jawaban_kuis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `murid`
--
ALTER TABLE `murid`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
