<?php
/* templates/form_guru.php - dipakai tambah_guru.php & ubah_guru.php */
$id = (int) ($_GET['id'] ?? 0);
$d = ['nama' => '', 'email' => '', 'telepon' => '', 'jabatan' => ''];
if ($mode === 'ubah') {
    $st = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'guru'"); $st->execute([$id]); $row = $st->fetch();
    if (!$row) { flash_set('err', 'Data guru tidak ditemukan.'); redirect('operator/data_guru.php'); }
    $d = $row;
}
$err = '';
if (is_post()) {
    csrf_cek();
    foreach (['nama', 'email', 'telepon', 'jabatan'] as $k) $d[$k] = trim($_POST[$k] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?'); $st->execute([$d['email'], $id]); $dobel = (int) $st->fetchColumn();
    if ($d['nama'] === '') $err = 'Nama guru wajib diisi.';
    elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err = 'Email tidak valid.';
    elseif ($dobel) $err = 'Email sudah dipakai akun lain.';
    elseif (!telepon_valid($d['telepon'])) $err = 'Nomor telepon hanya boleh berisi angka, +, - dan spasi (maks 20 karakter).';
    elseif ($mode === 'tambah' && !password_kuat($pass)) $err = MSG_PASSWORD;
    elseif ($mode === 'ubah' && $pass !== '' && !password_kuat($pass)) $err = MSG_PASSWORD;
    else {
        $tel = $d['telepon'] ?: null; $jab = $d['jabatan'] ?: null;
        if ($mode === 'ubah') {
            $pdo->prepare('UPDATE users SET nama=?, email=?, telepon=?, jabatan=? WHERE id=?')->execute([$d['nama'], $d['email'], $tel, $jab, $id]);
            if ($pass !== '') $pdo->prepare('UPDATE users SET password=? WHERE id=?')->execute([password_hash($pass, PASSWORD_BCRYPT), $id]);
        } else {
            $pdo->prepare("INSERT INTO users (nama,email,telepon,jabatan,password,role) VALUES (?,?,?,?,?,'guru')")->execute([$d['nama'], $d['email'], $tel, $jab, password_hash($pass, PASSWORD_BCRYPT)]);
        }
        flash_set('ok', 'Data guru berhasil disimpan.');
        redirect('operator/data_guru.php');
    }
}
$role = 'operator'; $judul = 'Data Guru'; $menu = 'data_guru';
require __DIR__ . '/header.php';
?>
<h3 class="form-title"><?= $mode === 'ubah' ? 'Ubah' : 'Tambah' ?> Data Guru</h3>
<form method="post" class="form-grid" novalidate>
  <?= csrf_field() ?>
  <div class="form-col">
    <label for="nama">Nama Lengkap *</label><input id="nama" name="nama" value="<?= e($d['nama']) ?>" placeholder="Masukkan Nama Guru">
    <label for="email">Email * (dipakai untuk login)</label><input id="email" name="email" type="email" value="<?= e($d['email']) ?>" placeholder="nama@sekolah.sch.id" autocomplete="off">
    <label for="telepon">Telepon</label><input id="telepon" name="telepon" value="<?= e($d['telepon']) ?>" placeholder="08xxxxxxxxxx">
    <label for="jabatan">Jabatan</label><input id="jabatan" name="jabatan" value="<?= e($d['jabatan']) ?>" placeholder="Contoh : Guru Kelas TK A">
    <label for="pw"><?= $mode === 'ubah' ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password *' ?></label>
    <?= input_password('pw', 'password', 'new-password') ?>
  </div>
  <aside class="hint"><h4><span class="ic">!</span> Petunjuk Pengisian</h4><ul><li>Email harus unik dan dipakai guru untuk masuk.</li><li><?= e(MSG_PASSWORD) ?></li><li>Guru dapat mengubah password sendiri lewat menu profil atau "Lupa password".</li></ul></aside>
  <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
  <div class="form-act"><button class="btn btn-ok lg" type="submit">Simpan</button><a class="btn btn-bad lg" href="data_guru.php">Batal</a></div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
