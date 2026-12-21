<?php
/* templates/form_materi.php - dipakai tambah_materi.php & ubah_materi.php */
$id = (int) ($_GET['id'] ?? 0);
$d = ['kategori' => 'huruf', 'judul' => '', 'konten' => ''];
if ($mode === 'ubah') {
    $st = $pdo->prepare('SELECT * FROM materi WHERE id = ?'); $st->execute([$id]); $row = $st->fetch();
    if (!$row) { flash_set('err', 'Materi tidak ditemukan.'); redirect('operator/materi.php'); }
    $d = $row;
}
$err = '';
if (is_post()) {
    csrf_cek();
    $d['kategori'] = $_POST['kategori'] ?? ''; $d['judul'] = trim($_POST['judul'] ?? ''); $d['konten'] = trim($_POST['konten'] ?? '');
    if (!in_array($d['kategori'], ['huruf', 'angka', 'warna'], true)) $err = 'Kategori wajib dipilih.';
    elseif ($d['judul'] === '') $err = 'Judul wajib diisi.';
    elseif ($d['konten'] === '') $err = 'Konten materi wajib diisi.';
    else {
        // Gambar & audio tidak dipakai lagi: kolom di database dibiarkan, tidak diisi / tidak diubah.
        if ($mode === 'ubah') {
            $pdo->prepare('UPDATE materi SET kategori=?, judul=?, konten=? WHERE id=?')->execute([$d['kategori'], $d['judul'], $d['konten'], $id]);
        } else {
            $pdo->prepare('INSERT INTO materi (kategori,judul,konten) VALUES (?,?,?)')->execute([$d['kategori'], $d['judul'], $d['konten']]);
        }
        flash_set('ok', 'Materi berhasil disimpan.');
        redirect('operator/materi.php');
    }
}
$role = 'operator'; $judul = 'Materi'; $menu = 'materi';
require __DIR__ . '/header.php';
?>
<h3 class="form-title"><?= $mode === 'ubah' ? 'Ubah' : 'Tambah' ?> Materi</h3>
<form method="post" class="form-grid" style="grid-template-columns:minmax(0,720px)" novalidate>
  <?= csrf_field() ?>
  <div class="form-col">
    <label for="kat">Kategori *</label>
    <select id="kat" name="kategori"><?php foreach (['huruf', 'angka', 'warna'] as $k): ?><option value="<?= $k ?>" <?= $d['kategori'] === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option><?php endforeach; ?></select>
    <label for="judul">Judul *</label><input id="judul" name="judul" value="<?= e($d['judul']) ?>" placeholder="Contoh : Huruf A - D">
    <label for="konten">Konten *</label><textarea id="konten" name="konten" rows="7" placeholder="Isi Materi..."><?= e($d['konten']) ?></textarea>
    <small class="muted">Huruf/Angka: pisahkan dengan spasi (A B C D). Warna: tulis nama warna (merah hijau biru).</small>
  </div>
  <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
  <div class="form-act"><button class="btn btn-ok lg" type="submit">Simpan</button><a class="btn btn-bad lg" href="materi.php">Batal</a></div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
