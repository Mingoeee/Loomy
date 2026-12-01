<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT h.*, m.nama FROM hasil_kuis h JOIN murid m ON m.id=h.murid_id WHERE h.id = ?'); $st->execute([$id]); $h = $st->fetch();
if (!$h) { flash_set('err', 'Hasil kuis tidak ditemukan.'); redirect('guru/guru_laporan.php'); }
$err = '';
if (is_post()) {
    csrf_cek();
    $nilai = $_POST['nilai'] ?? ''; $cat = trim($_POST['catatan'] ?? '');
    if ($nilai === '' || !ctype_digit($nilai) || (int) $nilai > 100) $err = 'Nilai harus berupa angka 0 sampai 100.';
    else {
        $pdo->prepare("UPDATE hasil_kuis SET nilai=?, catatan=?, status_koreksi='sudah', guru_id=? WHERE id=?")->execute([(int) $nilai, $cat, $USER['id'], $id]);
        flash_set('ok', 'Hasil koreksi untuk ' . $h['nama'] . ' disimpan.');
        redirect('guru/guru_laporan.php');
    }
    $h['nilai'] = $nilai; $h['catatan'] = $cat;
}
$st = $pdo->prepare('SELECT j.jawaban, j.benar, s.pertanyaan FROM jawaban_kuis j JOIN soal s ON s.id=j.soal_id WHERE j.hasil_id = ? ORDER BY j.id'); $st->execute([$id]); $rinci = $st->fetchAll();
$role = 'guru'; $judul = 'Koreksi Kuis'; $menu = 'laporan';
require __DIR__ . '/../templates/header.php';
?>
<div class="kform">
  <h3>Koreksi: <?= e($h['nama']) ?> <?= badge_koreksi($h['status_koreksi']) ?></h3>
  <?php if ($rinci): ?>
    <ul class="jawaban"><?php foreach ($rinci as $r): ?><li class="<?= $r['benar'] ? 'good' : 'wrong' ?>"><?= e($r['pertanyaan']) ?> &mdash; jawaban <b><?= e($r['jawaban']) ?></b> <?= $r['benar'] ? '✔' : '✘' ?></li><?php endforeach; ?></ul>
  <?php else: ?><p class="muted">Rincian jawaban tidak tersedia untuk data contoh ini.</p><?php endif; ?>
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <label for="nilai">Nilai (0-100)</label><input id="nilai" type="number" name="nilai" min="0" max="100" value="<?= e($h['nilai']) ?>">
    <label for="catatan">Catatan</label><textarea id="catatan" name="catatan" rows="3"><?= e($h['catatan']) ?></textarea>
    <?php if ($err): ?><p class="form-err" role="alert" style="margin-top:10px"><?= e($err) ?></p><?php endif; ?>
    <div class="form-act" style="justify-content:flex-start"><button class="btn btn-ok lg" type="submit">Simpan koreksi</button><a class="btn btn-bad lg" href="guru_laporan.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
