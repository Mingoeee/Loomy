<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT h.*, m.nama, m.kelas, j.judul, j.tanggal AS tgl_jadwal
    FROM hasil_kuis h JOIN murid m ON m.id = h.murid_id JOIN jadwal j ON j.id = h.jadwal_id WHERE h.id = ?');
$st->execute([$id]); $h = $st->fetch();
if (!$h) { flash_set('err', 'Hasil kuis tidak ditemukan.'); redirect('guru/guru_laporan.php'); }

$rinci = rincian_hasil($id);           // jawaban murid per soal (benar / salah)
$rg = ringkas_rincian($rinci);         // akurasi total + per materi (huruf, angka, warna)
$err = '';
if (is_post()) {
    csrf_cek();
    $nilai = $_POST['nilai'] ?? ''; $cat = trim($_POST['catatan'] ?? '');
    if ($nilai === '' || !ctype_digit($nilai) || (int) $nilai > 100) $err = 'Nilai harus berupa angka 0 sampai 100.';
    elseif (strlen($cat) > 2000) $err = 'Catatan terlalu panjang (maksimal 2000 karakter).';
    else {
        $pdo->prepare("UPDATE hasil_kuis SET nilai=?, catatan=?, status_koreksi='sudah', guru_id=? WHERE id=?")->execute([(int) $nilai, $cat, $USER['id'], $id]);
        flash_set('ok', 'Hasil koreksi untuk ' . $h['nama'] . ' disimpan. Catatan ini akan tampil di laporan operator dan raport.');
        redirect('guru/guru_laporan.php');
    }
    $h['nilai'] = $nilai; $h['catatan'] = $cat;
}
// kalimat saran untuk tombol "Buat saran catatan"
$saran = $rg['total']
    ? $h['nama'] . ': ' . ($rg['persen'] === 100 ? 'semua soal dijawab benar, pertahankan!' : analisis_rincian($rg))
    : '';
$role = 'guru'; $judul = 'Koreksi Kuis'; $menu = 'laporan';
require __DIR__ . '/../template/header.php';
?>
<div class="koreksi">
  <h3>Koreksi: <?= e($h['nama']) ?> <?= badge_koreksi($h['status_koreksi']) ?></h3>
  <p class="muted"><?= e($h['kelas']) ?> &middot; <?= e($h['judul']) ?> &middot; dikerjakan <?= e(tgl_indo($h['dikerjakan_at'])) ?></p>

  <?php if ($rinci): ?>
    <h4 class="sub-judul">Ringkasan jawaban</h4>
    <?= ringkasan_akurasi_html($rg) ?>
    <h4 class="sub-judul">Jawaban murid per soal</h4>
    <div class="scroll-x"><?= tabel_rincian($rinci) ?></div>
  <?php else: ?>
    <p class="muted">Rincian jawaban per soal tidak tersedia untuk hasil ini (data contoh lama). Anda tetap dapat mengisi nilai dan catatan.</p>
  <?php endif; ?>

  <form method="post" class="pform" novalidate>
    <?= csrf_field() ?>
    <h4 class="sub-judul">Nilai dan catatan guru</h4>
    <label for="nilai">Nilai (0-100)</label>
    <input id="nilai" type="number" name="nilai" min="0" max="100" value="<?= e($h['nilai']) ?>">
    <?php if ($rinci): ?><button type="button" class="btn btn-hitam sm" data-isi="nilai" data-nilai="<?= (int) $rg['persen'] ?>">Pakai nilai otomatis (<?= (int) $rg['persen'] ?>)</button><?php endif; ?>
    <label for="catatan">Catatan untuk murid (tampil di laporan operator dan raport)</label>
    <textarea id="catatan" name="catatan" rows="4" placeholder="Contoh: sudah baik mengenal huruf, perlu latihan menghitung benda."><?= e($h['catatan']) ?></textarea>
    <?php if ($saran): ?><button type="button" class="btn btn-hitam sm" data-saran="<?= e($saran) ?>">Buat saran catatan dari hasil</button><?php endif; ?>
    <?php if ($err): ?><p class="form-err" role="alert" style="margin-top:10px"><?= e($err) ?></p><?php endif; ?>
    <div class="form-act" style="justify-content:flex-start"><button class="btn btn-ok lg" type="submit">Simpan koreksi</button><a class="btn btn-bad lg" href="guru_laporan.php">Batal</a></div>
  </form>
</div>
<?php require __DIR__ . '/../template/footer.php'; ?>
