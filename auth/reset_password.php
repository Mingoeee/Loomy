<?php
/* Halaman tujuan tautan dari email: membuat password baru */
require_once __DIR__ . '/../config/koneksi.php';
$token = $_POST['token'] ?? ($_GET['token'] ?? '');
$row = null;
if (preg_match('/^[a-f0-9]{64}$/', $token)) {
    $st = $pdo->prepare('SELECT * FROM password_resets WHERE token_hash = ? AND expires_at > NOW()');
    $st->execute([hash('sha256', $token)]);
    $row = $st->fetch();
}
$err = '';
if ($row && is_post()) {
    csrf_cek();
    $p1 = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
    if (!password_kuat($p1)) $err = MSG_PASSWORD;
    elseif ($p1 !== $p2) $err = 'Konfirmasi password tidak sama.';
    else {
        $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($p1, PASSWORD_BCRYPT), $row['user_id']]);
        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$row['user_id']]);
        flash_set('ok', 'Password berhasil diubah. Silakan masuk dengan password baru.');
        redirect('auth/login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Baru - Loomy</title>
<link rel="stylesheet" href="<?= e(aset('css/style.css')) ?>">
</head>
<body>
<div class="login">
  <section class="login-l">
    <img src="<?= e(aset('images/logo-loomy.svg')) ?>" alt="Loomy">
    <h1>Password Baru</h1>
    <p>Buat password baru yang kuat dan belum pernah dipakai di situs lain.</p>
  </section>
  <section class="login-r">
    <h2>Buat Password Baru</h2>
    <?php if (!$row): ?>
      <div class="flash err" role="alert">Tautan tidak valid atau sudah kedaluwarsa.</div>
      <a class="login-back" href="<?= e(url('auth/lupa_password.php')) ?>">Minta tautan baru</a>
    <?php else: ?>
    <form method="post" novalidate>
      <?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
      <label for="password">Password baru :</label><?= input_password('password', 'password', 'new-password') ?>
      <label for="password2">Ulangi password baru :</label><?= input_password('password2', 'password2', 'new-password') ?>
      <p class="muted" style="margin:-8px 0 14px"><?= e(MSG_PASSWORD) ?></p>
      <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
      <button class="btn" type="submit" style="width:100%">Simpan Password</button>
    </form>
    <?php endif; ?>
  </section>
</div>
<script src="<?= e(aset('js/main.js')) ?>"></script>
</body>
</html>
