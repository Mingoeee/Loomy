<?php
/* templates/form_materi.php - dipakai tambah_materi.php & ubah_materi.php */
$id = (int) ($_GET['id'] ?? 0);
$d = ['kategori' => 'huruf', 'judul' => '', 'konten' => '', 'gambar' => null, 'audio' => null];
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
        [$gBaru, $eg] = upload_file('gambar', 'gambar');
        [$aBaru, $ea] = upload_file('audio', 'audio');
        if ($eg || $ea) { $err = $eg ?: $ea; hapus_file($gBaru); hapus_file($aBaru); }
        else {
            $gambar = $gBaru ?: $d['gambar']; $audio = $aBaru ?: $d['audio'];
            if ($mode === 'ubah') {
                if ($gBaru) hapus_file($d['gambar']);
                if ($aBaru) hapus_file($d['audio']);
                $pdo->prepare('UPDATE materi SET kategori=?, judul=?, konten=?, gambar=?, audio=? WHERE id=?')->execute([$d['kategori'], $d['judul'], $d['konten'], $gambar, $audio, $id]);
            } else {
                $pdo->prepare('INSERT INTO materi (kategori,judul,konten,gambar,audio) VALUES (?,?,?,?,?)')->execute([$d['kategori'], $d['judul'], $d['konten'], $gambar, $audio]);
            }
            flash_set('ok', 'Materi berhasil disimpan.');
            redirect('operator/materi.php');
        }
    }
}
$role = 'operator'; $judul = 'Materi'; $menu = 'materi';
require __DIR__ . '/header.php';
?>
<h3 class="form-title"><?= $mode === 'ubah' ? 'Ubah' : 'Tambah' ?> Materi</h3>
<form method="post" class="form-grid" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>
  <div class="form-col">
    <label for="kat">Kategori *</label>
    <select id="kat" name="kategori"><?php foreach (['huruf', 'angka', 'warna'] as $k): ?><option value="<?= $k ?>" <?= $d['kategori'] === $k ? 'selected' : '' ?>><?= ucfirst($k) ?></option><?php endforeach; ?></select>
    <label for="judul">Judul *</label><input id="judul" name="judul" value="<?= e($d['judul']) ?>" placeholder="Contoh : Huruf A - D">
    <label for="konten">Konten *</label><textarea id="konten" name="konten" rows="7" placeholder="Isi Materi..."><?= e($d['konten']) ?></textarea>
    <small class="muted">Huruf/Angka: pisahkan dengan spasi (A B C D). Warna: tulis nama warna (merah hijau biru).</small>
  </div>
  <div class="form-col">
    <label>Gambar (.png / .jpg, maks 2 MB)</label>
    <label class="filebox" data-type="image"><span class="fb-text"><?= $d['gambar'] ? 'Gambar tersimpan. Pilih untuk mengganti.' : 'Pilih / Seret gambar ( .png / .jpg)' ?></span><input type="file" name="gambar" accept=".png,.jpg,.jpeg,image/png,image/jpeg" hidden></label>
    <label>Audio (.mp3, maks 5 MB)</label>
    <label class="filebox"><span class="fb-text"><?= $d['audio'] ? 'Audio tersimpan. Pilih untuk mengganti.' : 'Pilih File Audio ( .mp3 )' ?></span><input type="file" name="audio" accept=".mp3,audio/mpeg" hidden></label>
  </div>
  <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
  <div class="form-act"><button class="btn btn-ok lg" type="submit">Simpan</button><a class="btn btn-bad lg" href="materi.php">Batal</a></div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
