<?php
require_once __DIR__ . "/../config/koneksi.php";
$USER = wajib_role("operator");
$mode = "tambah";
require __DIR__ . "/../template/form_jadwal.php";
