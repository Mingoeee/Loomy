<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
$role = 'guru'; $menu = 'materi'; $kembali = 'guru_materi.php';
require __DIR__ . '/../templates/detail_materi.php';
