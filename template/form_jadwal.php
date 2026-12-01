<?php
/* templates/form_jadwal.php - dipakai tambah_jadwal.php & ubah_jadwal.php */
$id = (int) ($_GET['id'] ?? 0);
$d = ['judul' => '', 'jenis' => 'belajar', 'kelas' => 'Semua', 'tanggal' => '', 'jam_mulai' => '09:00', 'jam_selesai' => '09:30'];
if ($mode === 'ubah') {
    $st = $pdo->prepare('SELECT * FROM jadwal WHERE id = ?'); $st->execute([$id]); $row = $st->fetch();
    if (!$row) { flash_set('err', 'Jadwal tidak ditemukan.'); redirect('operator/jadwal.php'); }
    $d = $row; $d['jam_mulai'] = substr($d['jam_mulai'], 0, 5); $d['jam_selesai'] = substr($d['jam_selesai'], 0, 5);
}
$err = '';
if (is_post()) {
    csrf_cek();
    foreach (['judul', 'jenis', 'kelas', 'tanggal', 'jam_mulai', 'jam_selesai'] as $k) $d[$k] = trim($_POST[$k] ?? '');
    if ($d['judul'] === '') $err = 'Judul jadwal wajib diisi.';
    elseif (!in_array($d['jenis'], ['belajar', 'kuis'], true)) $err = 'Jenis wajib dipilih.';
    elseif (!in_array($d['kelas'], ['Semua', 'TK A', 'TK B'], true)) $err = 'Kelas wajib dipilih.';
    elseif (!tgl_valid($d['tanggal'])) $err = 'Tanggal wajib diisi dengan benar.';
    elseif (!jam_valid($d['jam_mulai']) || !jam_valid($d['jam_selesai']) || $d['jam_selesai'] <= $d['jam_mulai']) $err = 'Jam selesai harus setelah jam mulai.';
    else {
        $v = [$d['judul'], $d['jenis'], $d['kelas'], $d['tanggal'], $d['jam_mulai'], $d['jam_selesai']];
        if ($mode === 'ubah') $pdo->prepare('UPDATE jadwal SET judul=?, jenis=?, kelas=?, tanggal=?, jam_mulai=?, jam_selesai=? WHERE id=?')->execute([...$v, $id]);
        else $pdo->prepare('INSERT INTO jadwal (judul,jenis,kelas,tanggal,jam_mulai,jam_selesai) VALUES (?,?,?,?,?,?)')->execute($v);
        flash_set('ok', 'Jadwal berhasil disimpan.');
        redirect('operator/jadwal.php');
    }
}
$role = 'operator'; $judul = 'Jadwal'; $menu = 'jadwal';
require __DIR__ . '/header.php';
?>
<h3 class="form-title"><?= $mode === 'ubah' ? 'Ubah' : 'Tambah' ?> Jadwal</h3>
<form method="post" class="form-grid" novalidate>
  <?= csrf_field() ?>
  <div class="form-col">
    <div class="row3">
      <div><label for="judul">Judul Jadwal *</label><input id="judul" name="judul" value="<?= e($d['judul']) ?>" placeholder="Contoh : Belajar Huruf"></div>
      <div><label for="jm">Jam Mulai</label><input id="jm" type="time" name="jam_mulai" value="<?= e($d['jam_mulai']) ?>"></div>
      <div><label for="js">Jam Selesai</label><input id="js" type="time" name="jam_selesai" value="<?= e($d['jam_selesai']) ?>"></div>
    </div>
    <label>Jenis *</label>
    <div class="radios">
      <label class="radio"><input type="radio" name="jenis" value="belajar" <?= $d['jenis'] === 'belajar' ? 'checked' : '' ?>><span></span>Belajar</label>
      <label class="radio"><input type="radio" name="jenis" value="kuis" <?= $d['jenis'] === 'kuis' ? 'checked' : '' ?>><span></span>Kuis</label>
    </div>
    <label for="kls">Kelas *</label>
    <select id="kls" name="kelas"><?php foreach (['Semua' => 'Semua Kelas', 'TK A' => 'TK A', 'TK B' => 'TK B'] as $v => $t): ?><option value="<?= $v ?>" <?= $d['kelas'] === $v ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?></select>
    <label for="tgl">Tanggal *</label><input id="tgl" type="date" name="tanggal" value="<?= e($d['tanggal']) ?>">
  </div>
  <aside class="hint"><h4><span class="ic">!</span> Petunjuk Pengisian</h4><ul><li>Jenis Kuis: tambahkan soal di menu Kuis.</li><li>Murid melihat jadwal di beranda.</li><li>Pilih kelas agar jadwal bisa dicetak per kelas.</li></ul></aside>
  <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
  <div class="form-act"><button class="btn btn-ok lg" type="submit">Simpan</button><a class="btn btn-bad lg" href="jadwal.php">Batal</a></div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
