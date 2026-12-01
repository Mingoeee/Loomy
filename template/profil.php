<?php
/* templates/profil.php - profil akun. Butuh $role (operator|guru) dan $USER */
$err = ''; $errPw = '';
$d = ['nama' => $USER['nama'], 'email' => $USER['email'], 'telepon' => (string) $USER['telepon'], 'jabatan' => (string) $USER['jabatan']];
if (is_post()) {
    csrf_cek();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'profil') {
        foreach (['nama', 'email', 'telepon', 'jabatan'] as $k) $d[$k] = trim($_POST[$k] ?? '');
        $st = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?'); $st->execute([$d['email'], $USER['id']]);
        if ($d['nama'] === '') $err = 'Nama wajib diisi.';
        elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err = 'Email tidak valid.';
        elseif ((int) $st->fetchColumn()) $err = 'Email sudah dipakai akun lain.';
        elseif (!telepon_valid($d['telepon'])) $err = 'Nomor telepon hanya boleh berisi angka, +, - dan spasi.';
        else {
            $pdo->prepare('UPDATE users SET nama=?, email=?, telepon=?, jabatan=? WHERE id=?')->execute([$d['nama'], $d['email'], $d['telepon'] ?: null, $d['jabatan'] ?: null, $USER['id']]);
            flash_set('ok', 'Profil berhasil diperbarui.');
            redirect($role . '/' . $role . '_profil.php');
        }
    } elseif ($aksi === 'password') {
        $lama = $_POST['lama'] ?? ''; $p1 = $_POST['baru'] ?? ''; $p2 = $_POST['baru2'] ?? '';
        if (!password_verify($lama, $USER['password'])) $errPw = 'Password saat ini salah.';
        elseif (!password_kuat($p1)) $errPw = MSG_PASSWORD;
        elseif ($p1 !== $p2) $errPw = 'Konfirmasi password baru tidak sama.';
        else {
            $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($p1, PASSWORD_BCRYPT), $USER['id']]);
            flash_set('ok', 'Password berhasil diubah.');
            redirect($role . '/' . $role . '_profil.php');
        }
    }
}
$judul = 'Profil'; $menu = 'profil';
require __DIR__ . '/header.php';
?>
<div class="profil-grid">
  <section class="kartu-profil">
    <img src="<?= e(aset('images/' . $role . '/avatar.svg')) ?>" alt="">
    <h3><?= e($USER['nama']) ?></h3>
    <span class="badge"><?= $role === 'guru' ? 'Guru' : 'Operator' ?></span>
    <dl><dt>Email</dt><dd><?= e($USER['email']) ?></dd><dt>Telepon</dt><dd><?= e($USER['telepon'] ?: '-') ?></dd><dt>Jabatan</dt><dd><?= e($USER['jabatan'] ?: '-') ?></dd></dl>
    <?php if ($role === 'guru'): ?><p style="margin-top:18px"><a class="btn btn-hitam" href="guru_layout.php">Pengaturan Layout</a></p><?php endif; ?>
  </section>
  <div>
    <form method="post" class="pform" novalidate>
      <?= csrf_field() ?><input type="hidden" name="aksi" value="profil">
      <h3>Ubah Biodata</h3>
      <label for="nama">Nama Lengkap</label><input id="nama" name="nama" value="<?= e($d['nama']) ?>">
      <label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($d['email']) ?>">
      <label for="telepon">Telepon</label><input id="telepon" name="telepon" value="<?= e($d['telepon']) ?>">
      <label for="jabatan">Jabatan</label><input id="jabatan" name="jabatan" value="<?= e($d['jabatan']) ?>">
      <?php if ($err): ?><p class="form-err" role="alert" style="margin-top:10px"><?= e($err) ?></p><?php endif; ?>
      <button class="btn btn-ok" type="submit">Simpan Biodata</button>
    </form>
    <form method="post" class="pform" novalidate>
      <?= csrf_field() ?><input type="hidden" name="aksi" value="password">
      <h3>Ubah Password</h3>
      <label for="lama">Password saat ini</label><?= input_password('lama', 'lama') ?>
      <label for="baru">Password baru</label><?= input_password('baru', 'baru', 'new-password') ?>
      <label for="baru2">Ulangi password baru</label><?= input_password('baru2', 'baru2', 'new-password') ?>
      <small class="muted"><?= e(MSG_PASSWORD) ?></small>
      <?php if ($errPw): ?><p class="form-err" role="alert" style="margin-top:10px"><?= e($errPw) ?></p><?php endif; ?>
      <button class="btn btn-ok" type="submit">Simpan Password</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
