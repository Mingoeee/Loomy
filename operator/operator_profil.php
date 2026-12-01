<?php
require_once __DIR__ . "/../config/koneksi.php";
$USER = wajib_role("operator");
$role = "operator";
require __DIR__ . "/../templates/profil.php";
