<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$role = 'operator'; $menu = 'materi'; $kembali = 'materi.php';
require __DIR__ . '/../templates/detail_materi.php';
