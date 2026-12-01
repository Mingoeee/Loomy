<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
if (is_post()) {
    csrf_cek();
    $uk = $_POST['ukuran'] ?? ''; $tm = $_POST['tema'] ?? '';
    if (in_array($uk, ['normal', 'besar'], true) && in_array($tm, ['peach', 'mint', 'sky'], true)) {
        $pdo->prepare('UPDATE users SET layout_ukuran=?, layout_tema=? WHERE id=?')->execute([$uk, $tm, $USER['id']]);
        flash_set('ok', 'Tampilan disimpan.');
    }
    redirect('guru/guru_layout.php');
}
$role = 'guru'; $judul = 'Pengaturan Layout'; $menu = 'layout';
require __DIR__ . '/../templates/header.php';
?>
<form id="formLayout" method="post" class="layout-form">
  <?= csrf_field() ?>
  <fieldset><legend>Ukuran tampilan</legend><div class="radios">
    <label class="radio"><input type="radio" name="ukuran" value="normal" <?= $USER['layout_ukuran'] === 'normal' ? 'checked' : '' ?>><span></span>Normal</label>
    <label class="radio"><input type="radio" name="ukuran" value="besar" <?= $USER['layout_ukuran'] === 'besar' ? 'checked' : '' ?>><span></span>Besar (tulisan &amp; tombol)</label></div></fieldset>
  <fieldset><legend>Warna tema</legend><div class="radios">
    <?php foreach (['peach' => 'Peach', 'mint' => 'Mint', 'sky' => 'Langit'] as $v => $t): ?>
      <label class="radio"><input type="radio" name="tema" value="<?= $v ?>" <?= $USER['layout_tema'] === $v ? 'checked' : '' ?>><span></span><?= $t ?></label>
    <?php endforeach; ?></div></fieldset>
  <button class="btn btn-ok lg" type="submit">Simpan</button>
</form>
<?php require __DIR__ . '/../templates/footer.php'; ?>
