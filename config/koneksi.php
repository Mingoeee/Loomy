<?php
/* =========================================================
   config/koneksi.php - koneksi database MySQL (PDO) + session
   Ubah DB_USER / DB_PASS sesuai server kamu (XAMPP default: root, kosong)
   ========================================================= */
const DB_HOST = 'localhost';
const DB_NAME = 'loomy';
const DB_USER = 'root';
const DB_PASS = '';

const KKM = 70;               // nilai >= KKM => "Terpenuhi"
const SESSION_MENIT = 30;     // session timeout guru & operator
const STRICT_JADWAL = false;  // true = murid hanya bisa kuis pada/ setelah tanggal jadwal

const SEKOLAH = 'TK Ceria';                       // dipakai pada kop halaman cetak
const ALAMAT_SEKOLAH = 'Jl. Contoh No. 1, Jakarta'; // ubah sesuai sekolah
const MAIL_DARI = 'no-reply@loomy.local';         // pengirim email lupa password
const MODE_DEV = true;                            // true = tautan reset password juga ditampilkan di layar (karena mail() di XAMPP biasanya belum aktif). Set false saat produksi!

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif, database "loomy" sudah di-import (database/loomy.sql), dan pengaturan di config/koneksi.php benar.');
}

require_once __DIR__ . '/fungsi.php';
