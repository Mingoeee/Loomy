<?php
/* templates/header.php - bagian atas HTML + sidebar/topbar.
   Variabel dari halaman: $role (operator|guru|murid), $judul, $menu */
$role  = $role ?? 'publik';
$judul = $judul ?? '';
$menu  = $menu ?? '';
$u = in_array($role, ['guru', 'operator'], true) ? user_login() : null;
$ukuran = ($role === 'guru' && $u) ? $u['layout_ukuran'] : 'normal';
$tema   = ($role === 'guru' && $u) ? $u['layout_tema'] : 'peach';
$MENU = [
    'operator' => [['dashboard', 'Dashboard', 'operator_dashboard.php'], ['data_murid', 'Data Murid', 'data_murid.php'], ['data_guru', 'Data Guru', 'data_guru.php'], ['jadwal', 'Jadwal', 'jadwal.php'], ['materi', 'Materi', 'materi.php'], ['kuis', 'Kuis', 'kuis.php'], ['laporan', 'Laporan', 'laporan.php']],
    'guru'     => [['dashboard', 'Dashboard', 'guru_dashboard.php'], ['murid', 'Data Murid', 'guru_murid.php'], ['jadwal', 'Jadwal', 'guru_jadwal.php'], ['materi', 'Materi', 'guru_materi.php'], ['laporan', 'Laporan', 'guru_laporan.php']],
];
$logo = '<img src="' . e(aset('images/logo-loomy.svg')) . '" alt="Loomy">';
?>
<!DOCTYPE html>
<html lang="id" data-size="<?= e($ukuran) ?>" data-theme="<?= e($tema) ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($judul) ?> - Loomy</title>
<link rel="stylesheet" href="<?= e(aset('css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(aset('css/' . $role . '.css')) ?>">
</head>
<body class="<?= $role === 'murid' ? 'murid' : '' ?>" data-role="<?= e($role) ?>">
<?php if ($role === 'murid'): $m = murid_aktif(); ?>
<header class="m-top">
  <a class="m-logo" href="<?= e(url('murid/murid_home.php')) ?>"><?= $logo ?></a>
  <nav class="m-nav"><a href="<?= e(url('murid/murid_home.php')) ?>">🏠 Beranda</a></nav>
  <span class="m-who"><?= $m ? '👋 ' . e($m['nama']) : '' ?></span>
</header>
<main class="m-main">
<?php else: ?>
<div class="layout">
  <aside class="sidebar">
    <a class="side-logo" href="<?= e(url($role . '/' . $MENU[$role][0][2])) ?>"><?= $logo ?></a>
    <nav>
      <?php foreach ($MENU[$role] as [$_k, $_t, $_h]): ?>
        <a class="<?= $_k === $menu ? 'on' : '' ?>" href="<?= e(url($role . '/' . $_h)) ?>"><?= e($_t) ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="side-out" href="<?= e(url('auth/logout.php')) ?>">Keluar</a>
  </aside>
  <div class="main">
    <header class="topbar">
      <h1><?= e($judul) ?></h1>
      <?php $av = '<img src="' . e(aset('images/' . $role . '/avatar.svg')) . '" alt="">'; ?>
      <?php if ($u): $profilUrl = url($role . '/' . $role . '_profil.php'); ?>
      <div class="who-wrap">
        <a class="who" href="<?= e($profilUrl) ?>" aria-label="Buka profil <?= e($u['nama']) ?>"><?= e($u['nama']) ?> (<?= $role === 'guru' ? 'Guru' : 'Operator' ?>) <?= $av ?></a>
        <div class="who-card" role="tooltip">
          <b><?= e($u['nama']) ?></b><small><?= $role === 'guru' ? 'Guru' : 'Operator' ?><?= $u['jabatan'] ? ' &middot; ' . e($u['jabatan']) : '' ?></small>
          <dl><dt>Email</dt><dd><?= e($u['email']) ?></dd><dt>Telepon</dt><dd><?= e($u['telepon'] ?: '-') ?></dd></dl>
          <small>Klik untuk membuka profil</small>
        </div>
      </div>
      <?php endif; ?>
    </header>
    <section class="content">
<?php endif; ?>
<?php if ($f = flash_get()): ?>
  <div class="flash <?= e($f[0]) ?>" role="status"><?= e($f[1]) ?></div>
<?php endif; ?>
