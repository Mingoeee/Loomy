<?php
require_once __DIR__ . "/../config/koneksi.php";
$USER = wajib_role("operator");
$mode = "ubah";
require __DIR__ . "/../template/form_jadwal.php";
