<?php
require_once __DIR__ . "/../config/koneksi.php";
$USER = wajib_role("guru");
$role = "guru";
require __DIR__ . "/../templates/profil.php";
