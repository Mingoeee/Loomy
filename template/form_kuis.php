<?php
/* templates/form_kuis.php - dipakai tambah_kuis.php & ubah_kuis.php */
$id = (int) ($_GET['id'] ?? 0);
$d = ['jadwal_id' => '', 'materi_id' => '', 'pertanyaan' => '', 'tampilan' => '', 'gambar' => null, 'pilihan_a' => '', 'pilihan_b' => '', 'pilihan_c' => '', 'jawaban_benar' => ''];
if ($mode === 'ubah') {
    $st = $pdo->prepare('SELECT * FROM soal WHERE id = ?'); $st->execute([$id]); $row = $st->fetch();
    if (!$row) { flash_set('err', 'Soal tidak ditemukan.'); redirect('operator/kuis.php'); }
    $d = $row;
}
$jadwalKuis = $pdo->query("SELECT * FROM jadwal WHERE jenis='kuis' ORDER BY tanggal, jam_mulai")->fetchAll();
$materiAll = $pdo->query('SELECT id, kategori, judul FROM materi ORDER BY kategori, id')->fetchAll();
$err = ''; $errField = '';
if (is_post()) {
    csrf_cek();
    foreach (['jadwal_id', 'materi_id', 'pertanyaan', 'tampilan', 'pilihan_a', 'pilihan_b', 'pilihan_c', 'jawaban_benar'] as $k) $d[$k] = trim($_POST[$k] ?? '');
    $ids = array_column($jadwalKuis, 'id'); $mids = array_column($materiAll, 'id');
    if (!$jadwalKuis) $err = 'Buat jadwal bertipe Kuis terlebih dahulu di menu Jadwal.';
    elseif (!in_array((int) $d['jadwal_id'], array_map('intval', $ids), true)) $err = 'Jadwal kuis wajib dipilih.';
    elseif (!in_array((int) $d['materi_id'], array_map('intval', $mids), true)) $err = 'Materi terkait wajib dipilih.';
    elseif ($d['pertanyaan'] === '') $err = 'Pertanyaan wajib diisi.';
    elseif (strlen($d['tampilan']) > 60) $err = 'Tampilan kotak maksimal 60 karakter.';
    elseif ($d['tampilan'] !== '' && $d['tampilan'][0] === '#' && !preg_match('/^#[0-9a-fA-F]{6}$/', $d['tampilan'])) $err = 'Kode warna harus berbentuk #rrggbb, contoh #ff0000.';
    elseif ($d['pilihan_a'] === '') $err = 'Pilihan A wajib diisi';
    elseif ($d['pilihan_b'] === '') $err = 'Pilihan B wajib diisi';
    elseif ($d['pilihan_c'] === '') $err = 'Pilihan C wajib diisi';
    elseif (!in_array($d['jawaban_benar'], ['A', 'B', 'C'], true)) $err = 'Pilih salah satu bulatan sebagai jawaban yang benar.';
    else {
        [$gBaru, $eg] = upload_file('gambar', 'gambar');
        if ($eg) $err = $eg;
        else {
            if ($gBaru && $mode === 'ubah') hapus_file($d['gambar']);
            $gambar = $gBaru ?: $d['gambar'];
            $v = [(int) $d['jadwal_id'], (int) $d['materi_id'], $d['pertanyaan'], $d['tampilan'] !== '' ? $d['tampilan'] : null, $gambar, $d['pilihan_a'], $d['pilihan_b'], $d['pilihan_c'], $d['jawaban_benar']];
            if ($mode === 'ubah') $pdo->prepare('UPDATE soal SET jadwal_id=?, materi_id=?, pertanyaan=?, tampilan=?, gambar=?, pilihan_a=?, pilihan_b=?, pilihan_c=?, jawaban_benar=? WHERE id=?')->execute([...$v, $id]);
            else $pdo->prepare('INSERT INTO soal (jadwal_id,materi_id,pertanyaan,tampilan,gambar,pilihan_a,pilihan_b,pilihan_c,jawaban_benar) VALUES (?,?,?,?,?,?,?,?,?)')->execute($v);
            flash_set('ok', 'Soal berhasil disimpan.');
            redirect('operator/kuis.php');
        }
    }
}
$role = 'operator'; $judul = 'Kuis'; $menu = 'kuis';
require __DIR__ . '/header.php';
?>
<h3 class="form-title"><?= $mode === 'ubah' ? 'Ubah' : 'Tambah' ?> Kuis</h3>
<form method="post" class="form-grid" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>
  <div class="form-col">
    <label for="jid">Jadwal Kuis *</label>
    <select id="jid" name="jadwal_id">
      <?php if (!$jadwalKuis): ?><option value="">Belum ada jadwal bertipe Kuis</option><?php endif; ?>
      <?php foreach ($jadwalKuis as $j): ?><option value="<?= (int) $j['id'] ?>" <?= (int) $d['jadwal_id'] === (int) $j['id'] ? 'selected' : '' ?>><?= e($j['judul']) ?> (<?= e(tgl_indo($j['tanggal'])) ?>)</option><?php endforeach; ?>
    </select>
    <label for="mid">Materi Terkait *</label>
    <select id="mid" name="materi_id"><?php foreach ($materiAll as $m): ?><option value="<?= (int) $m['id'] ?>" <?= (int) $d['materi_id'] === (int) $m['id'] ? 'selected' : '' ?>><?= e(ucfirst($m['kategori'])) ?> - <?= e($m['judul']) ?></option><?php endforeach; ?></select>
    <label for="tanya">Pertanyaan *</label><textarea id="tanya" name="pertanyaan" rows="3" placeholder="Contoh : Huruf apakah ini?"><?= e($d['pertanyaan']) ?></textarea>
    <label for="tampilan">Tampilan di layar murid (opsional)</label>
    <input id="tampilan" name="tampilan" value="<?= e($d['tampilan']) ?>" maxlength="60" placeholder="Contoh : 🍎🍎🍎  atau  A  atau  #ff0000 (warna)">
    <small class="muted">Isi kotak besar di layar kuis murid: emoji, huruf, angka, atau kode warna. Kosong = tanda tanya.</small>
    <label>Gambar Soal (opsional)</label>
    <label class="filebox" data-type="image"><span class="fb-text"><?= $d['gambar'] ? 'Gambar tersimpan. Pilih untuk mengganti.' : 'Pilih gambar soal' ?></span><input type="file" name="gambar" accept=".png,.jpg,.jpeg,image/png,image/jpeg" hidden></label>
  </div>
  <div class="form-col">
    <label>Pilihan Jawaban * (pilih yang benar)</label>
    <?php foreach (['A', 'B', 'C'] as $L): $f = 'pilihan_' . strtolower($L); ?>
      <div class="opt-row">
        <label class="radio" title="Jawaban benar <?= $L ?>"><input type="radio" name="jawaban_benar" value="<?= $L ?>" <?= $d['jawaban_benar'] === $L ? 'checked' : '' ?> aria-label="Jawaban <?= $L ?> benar"><span></span></label>
        <input name="<?= $f ?>" value="<?= e($d[$f]) ?>" placeholder="Jawaban <?= $L ?>" aria-label="Pilihan <?= $L ?>">
      </div>
    <?php endforeach; ?>
    <small class="muted">Bulatan terisi = jawaban benar</small>
  </div>
  <?php if ($err): ?><p class="form-err" role="alert"><?= e($err) ?></p><?php endif; ?>
  <div class="form-act"><button class="btn btn-ok lg" type="submit">Simpan</button><a class="btn btn-bad lg" href="kuis.php">Batal</a></div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
