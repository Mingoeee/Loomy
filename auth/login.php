<?php
require_once __DIR__ . '/../config/koneksi.php';
if ($u = user_login()) redirect(home_role($u['role']));

$err = ''; $info = flash_get();
if (!empty($_SESSION['timeout'])) { $err = 'Sesi berakhir karena tidak ada aktivitas. Silakan masuk lagi.'; unset($_SESSION['timeout']); }
$email = '';
if (is_post()) {
    csrf_cek();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if ($email === '' || $pass === '') {
        $err = 'Email dan password wajib diisi.';
    } else {
        $st = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch();
        if ($row && password_verify($pass, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['last'] = time();
            unset($_SESSION['murid_id']);
            redirect(home_role($row['role']));
        }
        $err = 'Email atau password salah. Silakan coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk - Loomy</title>
<link rel="stylesheet" href="<?= e(aset('css/style.css')) ?>">
</head>
<body>
<div class="login">
  <section class="login-l">
    <img src="<?= e(aset('images/LOOMY.png')) ?>" alt="Loomy">
    <h1>Selamat Datang</h1>
    <p>Masuk ke dashboard untuk mengakses modul pembelajaran, memantau aktivitas kelas, dan mengelola data sekolah dengan lebih praktis.</p>
  </section>
  <section class="login-r">
    <h2>Masuk</h2>
    <?php if ($info): ?><div class="flash <?= e($info[0]) ?>" role="status"><?= e($info[1]) ?></div><?php endif; ?>
    <form method="post" novalidate>
      <?= csrf_field() ?>
      <label for="email">Email :</label>
      <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="username" required>
      <label for="password">Password :</label>
      <?= input_password('password', 'password') ?>
      <a class="lupa" href="<?= e(url('auth/lupa_password.php')) ?>">Lupa password?</a>
      <?php if ($err): ?><p class="form-err" role="alert" style="margin-top:18px"><?= e($err) ?></p><?php endif; ?>
      <button class="btn" type="submit" style="width:100%">Masuk</button>
    </form>
    <!-- Kembali ke halaman Start murid -->
    <a class="login-back" href="<?= e(url('murid/index.php')) ?>">Kembali ke halaman utama</a>
    <small>&copy; <?= date('Y') ?> Loomy</small>
  </section>
</div>
<script src="<?= e(aset('js/main.js')) ?>"></script>
</body>
</html>
