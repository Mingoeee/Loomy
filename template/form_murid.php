<?php
/* templates/form_murid.php - dipakai tambah_murid.php & ubah_murid.php ($mode = tambah|ubah) */
$id = (int) ($_GET['id'] ?? 0);
$d = ['nama' => '', 'kelas' => '', 'tanggal_lahir' => ''];
if ($mode === 'ubah') {
    $st = $pdo->prepare('SELECT * FROM murid WHERE id = ?'); $st->execute([$id]); $row = $st->fetch();
    if (!$row) { flash_set('err', 'Data murid tidak ditemukan.'); redirect('operator/data_murid.php'); }
    $d = $row;
}
$err = '';
if (is_post()) {
    csrf_cek();
    $d['nama'] = trim($_POST['nama'] ?? ''); $d['kelas'] = $_POST['kelas'] ?? ''; $d['tanggal_lahir'] = $_POST['tanggal_lahir'] ?? '';
    if ($d['nama'] === '') $err = 'Nama lengkap wajib diisi.';
    elseif (!in_array($d['kelas'], ['TK A', 'TK B'], true)) $err = 'Kelas wajib dipilih.';
    elseif ($d['tanggal_lahir'] !== '' && !tgl_valid($d['tanggal_lahir'])) $err = 'Tanggal lahir tidak valid.';
    else {
        $tl = $d['tanggal_lahir'] ?: null;
        if ($mode === 'ubah') $pdo->prepare('UPDATE murid SET nama=?, kelas=?, tanggal_lahir=? WHERE id=?')->execute([$d['nama'], $d['kelas'], $tl, $id]);
        else $pdo->prepare('INSERT INTO murid (nama,kelas,tanggal_lahir) VALUES (?,?,?)')->execute([$d['nama'], $d['kelas'], $tl]);
        flash_set('ok', 'Data murid berhasil disimpan.');
        redirect('operator/data_murid.php');
    }
}
$role = 'operator'; $judul = 'Data Murid'; $menu = 'data_murid';
require __DIR__ . '/header.php';
?>
<h3 class="form-title"><?= $mode === 'ubah' ? 'Ubah' : 'Tambah' ?> Data Murid</h3>
<form method="post" class="form-grid" novalidate>
  <?= csrf_field() ?>
  <div class="form-col">
    <label for="nama">Nama Lengkap *</label><input id="nama" name="nama" value="<?= e($d['nama']) ?>" placeholder="Masukkan Nama Murid">
    <label for="kelas">Kelas *</label>
    <select id="kelas" name="kelas"><option value="">Pilih Kelas</option>
      <?php foreach (['TK A', 'TK B'] as $k): ?><option <?= $d['kelas'] === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
    </select>
    <label for="tgl">Tanggal Lahir</label><input id="tgl" type="date" name="tanggal_lahir" value="<?= e($d['tanggal_lahir']) ?>">
  </div>
  <aside class="hint"><h4><span class="ic">!</span> Petunjuk Pengisian</h4><ul><li>Isi nama sesuai data sekolah.</li><li>Pilih kelas TK A atau TK B.</li><li>Tanggal lahir untuk data usia.</li></ul></aside>
  <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
  <div class="form-act"><button class="btn btn-ok lg" type="submit">Simpan</button><a class="btn btn-bad lg" href="data_murid.php">Batal</a></div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
