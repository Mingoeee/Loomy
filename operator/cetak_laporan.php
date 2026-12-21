<?php
/* Cetak laporan hasil belajar (bentuk raport).
   ?murid_id=ID  -> raport satu murid
   ?kelas=TK A   -> raport semua murid di kelas itu (satu murid satu halaman); kosong = semua kelas */
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$mid = (int) ($_GET['murid_id'] ?? 0);
$kelas = kelas_filter($_GET['kelas'] ?? '');
$sql = 'SELECT h.*, m.nama, m.kelas, m.tanggal_lahir, j.judul, u.nama AS guru
        FROM hasil_kuis h JOIN murid m ON m.id = h.murid_id JOIN jadwal j ON j.id = h.jadwal_id LEFT JOIN users u ON u.id = h.guru_id';
$par = [];
if ($mid) { $sql .= ' WHERE h.murid_id = ?'; $par[] = $mid; }
elseif ($kelas) { $sql .= ' WHERE m.kelas = ?'; $par[] = $kelas; }
$sql .= ' ORDER BY m.kelas, m.nama, h.dikerjakan_at';
$st = $pdo->prepare($sql); $st->execute($par);
$per = [];
foreach ($st->fetchAll() as $r) $per[$r['murid_id']][] = $r;
// akurasi tiap kuis (dari jawaban per soal)
$ak = [];
if ($per) {
    $ids = [];
    foreach ($per as $rows) foreach ($rows as $r) $ids[] = (int) $r['id'];
    $in = implode(',', $ids);
    foreach ($pdo->query("SELECT hasil_id, COUNT(*) AS total, SUM(benar) AS benar FROM jawaban_kuis WHERE hasil_id IN ($in) GROUP BY hasil_id") as $a) $ak[$a['hasil_id']] = $a;
}

$judulCetak = 'Laporan Hasil Belajar';
$subCetak = $mid ? 'Raport Murid' : ($kelas ? 'Kelas ' . $kelas : 'Semua Kelas');
require __DIR__ . '/../template/cetak_atas.php';
foreach ($per as $rows): $m = $rows[0];
    $rata = (int) round(array_sum(array_column($rows, 'nilai')) / count($rows));
?>
<section class="raport">
  <table class="ident">
    <tr><td>Nama Murid</td><td>: <b><?= e($m['nama']) ?></b></td></tr>
    <tr><td>Kelas</td><td>: <?= e($m['kelas']) ?></td></tr>
    <tr><td>Tanggal Lahir</td><td>: <?= $m['tanggal_lahir'] ? e(tgl_indo($m['tanggal_lahir'])) : '-' ?></td></tr>
  </table>
  <table class="tbl">
    <tr><th class="c" style="width:36px">No</th><th>Kegiatan / Kuis</th><th>Tanggal</th><th class="c">Nilai</th><th>Akurasi</th><th>Keterangan</th><th>Catatan Guru</th></tr>
    <?php foreach ($rows as $i => $r): ?>
      <tr><td class="c"><?= $i + 1 ?></td><td><?= e($r['judul']) ?></td><td><?= e(tgl_indo($r['dikerjakan_at'])) ?></td><td class="c"><?= (int) $r['nilai'] ?></td>
        <td><?= isset($ak[$r['id']]) ? (int) $ak[$r['id']]['benar'] . ' dari ' . (int) $ak[$r['id']]['total'] . ' benar' : '-' ?></td>
        <td><?= e(kop_hasil((int) $r['nilai'])) ?><?= $r['status_koreksi'] === 'belum' ? '<br><small>(belum dikoreksi guru)</small>' : '' ?></td>
        <td><?= $r['catatan'] !== null && $r['catatan'] !== '' ? nl2br(e($r['catatan'])) . ($r['guru'] ? '<br><small>&mdash; ' . e($r['guru']) . '</small>' : '') : '-' ?></td></tr>
    <?php endforeach; ?>
    <tr><th colspan="3" style="text-align:right">Rata-rata nilai</th><th class="c"><?= $rata ?></th><th colspan="3"><?= e(kop_hasil($rata)) ?> (KKM <?= KKM ?>)</th></tr>
  </table>
  <?php if ($mid): foreach ($rows as $r): $rinci = rincian_hasil($r['id']); if (!$rinci) continue; $rg = ringkas_rincian($rinci); ?>
    <h3 class="rinci-j">Rincian jawaban: <?= e($r['judul']) ?> (<?= e(tgl_indo($r['dikerjakan_at'])) ?>) &mdash; <?= $rg['benar'] ?> dari <?= $rg['total'] ?> benar (<?= $rg['persen'] ?>%)</h3>
    <?= tabel_rincian($rinci, 'tbl') ?>
    <p class="analisis"><?= e(analisis_rincian($rg)) ?></p>
  <?php endforeach; endif; ?>
  <div class="ttd"><div>Guru Kelas<div class="garis">(...........................)</div></div><div>Operator<div class="garis"><?= e($USER['nama']) ?></div></div></div>
</section>
<?php endforeach; if (!$per): ?><p class="kosong">Belum ada hasil belajar untuk dicetak.</p><?php endif; ?>
<?php require __DIR__ . '/../template/cetak_bawah.php'; ?>
