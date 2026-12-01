<?php require_once __DIR__ . '/config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Loomy - Belajar Huruf, Angka dan Warna</title>
<link rel="stylesheet" href="<?= e(aset('css/style.css')) ?>">
</head>
<body>
<main class="landing">
  <img class="lg" src="<?= e(aset('images/logo-loomy.svg')) ?>" alt="Loomy">
  <h1>Belajar huruf, angka, dan warna sambil bermain</h1>
  <p>Media belajar interaktif untuk anak TK. Murid bisa langsung belajar tanpa login. Guru dan Operator masuk untuk mengelola pembelajaran.</p>
  <div class="go">
    <a class="btn btn-ok" href="<?= e(url('murid/murid_home.php')) ?>">Mulai Belajar</a>
    <a class="btn btn-main" href="<?= e(url('auth/login.php')) ?>">Masuk Guru / Operator</a>
  </div>
  <footer class="footer">&copy; <?= date('Y') ?> Loomy &middot; Media Belajar Huruf, Angka &amp; Warna untuk TK</footer>
</main>
</body>
</html>
