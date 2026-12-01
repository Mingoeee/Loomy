<?php /* templates/cetak_atas.php - kop halaman cetak. Butuh $judulCetak, $subCetak */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judulCetak) ?> - <?= e(SEKOLAH) ?></title>
<link rel="stylesheet" href="<?= e(aset('css/cetak.css')) ?>">
</head>
<body>
<div class="bar no-print"><button type="button" id="btnCetak">🖨 Cetak</button><button type="button" id="btnTutup">Tutup</button></div>
<div class="kop"><img src="<?= e(aset('images/logo-loomy.svg')) ?>" alt=""><div><h1><?= e(SEKOLAH) ?></h1><p><?= e(ALAMAT_SEKOLAH) ?></p></div></div>
<h2 class="jc"><?= e($judulCetak) ?></h2>
<p class="sub"><?= e($subCetak) ?></p>
