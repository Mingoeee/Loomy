<?php
require_once __DIR__ . "/../config/koneksi.php";
$USER = wajib_role("operator");
$role = "operator"; $menu = "laporan";
require __DIR__ . "/../templates/laporan.php";
