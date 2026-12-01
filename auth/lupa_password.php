<?php
/* Lupa password: verifikasi lewat email, lalu pengguna mengatur password baru sendiri (auth/reset_password.php) */
require_once __DIR__ . '/../config/koneksi.php';
if ($u = user_login()) redirect(home_role($u['role']));

$err = ''; $pesan = ''; $linkDev = ''; $email = '';
if (is_post()) {
    csrf_cek();
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Masukkan alamat email yang valid.';
    } else {
        $st = $pdo->prepare('SELECT id, nama FROM users WHERE email = ?'); $st->execute([$email]); $row = $st->fetch();
        if ($row) {
            $token = bin2hex(random_bytes(32));
            $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$row['id']]);
            $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))')
                ->execute([$row['id'], hash('sha256', $token)]);
            $link = url_abs('auth/reset_password.php?token=' . $token);
            kirim_email($email, 'Atur ulang password Loomy',
                "Halo {$row['nama']},\n\nKami menerima permintaan untuk mengatur ulang password akun Loomy Anda.\nKlik tautan berikut (berlaku 30 menit):\n\n$link\n\nJika Anda tidak merasa meminta ini, abaikan email ini.");
            if (MODE_DEV) $linkDev = $link;
        }
        // pesan sama baik email terdaftar maupun tidak (mencegah penebakan akun)
        $pesan = 'Jika email terdaftar, tautan untuk mengatur ulang password sudah dikirim. Tautan berlaku 30 menit.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password - Loomy</title>
<link rel="stylesheet" href="<?= e(aset('css/style.css')) ?>">
</head>
<body>
<div class="login">
  <section class="login-l">
    <img src="<?= e(aset('images/logo-loomy.svg')) ?>" alt="Loomy">
    <h1>Lupa Password?</h1>
    <p>Masukkan email akun Anda. Kami akan mengirim tautan verifikasi untuk membuat password baru.</p>
  </section>
  <section class="login-r">
    <h2>Atur Ulang Password</h2>
    <?php if ($pesan): ?><div class="flash ok" role="status"><?= e($pesan) ?></div><?php endif; ?>
    <?php if ($linkDev): ?><div class="flash err" role="status"><b>Mode pengembangan:</b> email belum tentu terkirim di XAMPP. Gunakan tautan ini:<br><a href="<?= e($linkDev) ?>" style="word-break:break-all;text-decoration:underline"><?= e($linkDev) ?></a></div><?php endif; ?>
    <form method="post" novalidate>
      <?= csrf_field() ?>
      <label for="email">Email :</label><input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="username" required>
      <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
      <button class="btn" type="submit" style="width:100%">Kirim Tautan</button>
    </form>
    <a class="login-back" href="<?= e(url('auth/login.php')) ?>">Kembali ke halaman masuk</a>
  </section>
</div>
<script src="<?= e(aset('js/main.js')) ?>"></script>
</body>
</html>
