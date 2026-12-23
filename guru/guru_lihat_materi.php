<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');

// Arahkan sesuai kategori materi supaya tampilannya sama dengan halaman belajar murid
$st = $pdo->prepare('SELECT kategori FROM materi WHERE id = ?');
$st->execute([(int) ($_GET['id'] ?? 0)]);
$kat = strtolower(trim((string) $st->fetchColumn()));
if ($kat === 'huruf') redirect('guru/guru_lihat_huruf.php');                  // pilihan Mengenal / Menulis Huruf
if ($kat === 'angka') redirect('guru/guru_lihat_angka.php');                  // pilihan Mengenal / Menulis Angka
if ($kat === 'warna') redirect('murid/BelajarWarna.php?dari=guru');           // halaman belajar warna murid

// Kategori lain / materi tidak ditemukan: tampilan lama
$role = 'guru'; $menu = 'materi'; $kembali = 'guru_materi.php';
require __DIR__ . '/../template/detail_materi.php';