<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$kelas = kelas_filter($_GET['kelas'] ?? '');
$sql = 'SELECT * FROM jadwal' . ($kelas ? " WHERE kelas = ? OR kelas = 'Semua'" : '') . ' ORDER BY tanggal, jam_mulai';
$st = $pdo->prepare($sql); $st->execute($kelas ? [$kelas] : []); $rows = $st->fetchAll();
$judulCetak = 'Jadwal Pembelajaran'; $subCetak = $kelas ? 'Kelas ' . $kelas : 'Semua Kelas';
require __DIR__ . '/../templates/cetak_atas.php';
?>
<table class="tbl">
  <tr><th class="c" style="width:40px">No</th><th>Judul</th><th class="c">Jenis</th><th class="c">Kelas</th><th>Tanggal</th><th class="c">Waktu</th></tr>
  <?php foreach ($rows as $i => $j): ?>
    <tr><td class="c"><?= $i + 1 ?></td><td><?= e($j['judul']) ?></td><td class="c"><?= e(ucfirst($j['jenis'])) ?></td><td class="c"><?= e($j['kelas']) ?></td><td><?= e(tgl_indo($j['tanggal'])) ?></td><td class="c"><?= e(jam($j['jam_mulai'])) ?> - <?= e(jam($j['jam_selesai'])) ?></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="6" class="kosong">Belum ada jadwal.</td></tr><?php endif; ?>
</table>
<?php require __DIR__ . '/../templates/cetak_bawah.php'; ?>
