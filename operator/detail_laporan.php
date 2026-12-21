<?php
/* Detail hasil kuis satu murid (hanya lihat): jawaban per soal + catatan dari guru */
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT h.*, m.nama, m.kelas, j.judul, u.nama AS guru
    FROM hasil_kuis h JOIN murid m ON m.id = h.murid_id JOIN jadwal j ON j.id = h.jadwal_id LEFT JOIN users u ON u.id = h.guru_id WHERE h.id = ?');
$st->execute([$id]); $h = $st->fetch();
if (!$h) { flash_set('err', 'Hasil kuis tidak ditemukan.'); redirect('operator/laporan.php'); }
$rinci = rincian_hasil($id); $rg = ringkas_rincian($rinci);
$role = 'operator'; $judul = 'Detail Laporan'; $menu = 'laporan';
require __DIR__ . '/../template/header.php';
?>
<div class="koreksi">
  <h3><?= e($h['nama']) ?> <?= badge_koreksi($h['status_koreksi']) ?></h3>
  <p class="muted"><?= e($h['kelas']) ?> &middot; <?= e($h['judul']) ?> &middot; dikerjakan <?= e(tgl_indo($h['dikerjakan_at'])) ?> &middot; nilai <b><?= (int) $h['nilai'] ?></b> <?= badge_kkm((int) $h['nilai']) ?></p>

  <h4 class="sub-judul">Catatan guru<?= $h['guru'] ? ' (' . e($h['guru']) . ')' : '' ?></h4>
  <div class="catatan-guru"><?= $h['status_koreksi'] === 'belum' ? '<span class="muted">Belum dikoreksi oleh guru.</span>' : ($h['catatan'] !== null && trim($h['catatan']) !== '' ? e($h['catatan']) : '<span class="muted">Guru tidak menambahkan catatan.</span>') ?></div>

  <?php if ($rinci): ?>
    <h4 class="sub-judul">Ringkasan jawaban</h4>
    <?= ringkasan_akurasi_html($rg) ?>
    <h4 class="sub-judul">Jawaban murid per soal</h4>
    <div class="scroll-x"><?= tabel_rincian($rinci) ?></div>
  <?php else: ?><p class="muted" style="margin-top:14px">Rincian jawaban per soal tidak tersedia untuk hasil ini (data contoh lama).</p><?php endif; ?>

  <div class="form-act" style="justify-content:flex-start"><a class="btn btn-hitam lg" target="_blank" rel="noopener" href="cetak_laporan.php?murid_id=<?= (int) $h['murid_id'] ?>">🖨 Cetak Raport</a><a class="btn btn-main lg" href="laporan.php">Kembali</a></div>
</div>
<?php require __DIR__ . '/../template/footer.php'; ?>
