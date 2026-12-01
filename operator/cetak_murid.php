<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$kelas = kelas_filter($_GET['kelas'] ?? '');
$sql = 'SELECT * FROM murid' . ($kelas ? ' WHERE kelas = ?' : '') . ' ORDER BY kelas, nama';
$st = $pdo->prepare($sql); $st->execute($kelas ? [$kelas] : []); $rows = $st->fetchAll();
$judulCetak = 'Data Murid'; $subCetak = $kelas ? 'Kelas ' . $kelas : 'Semua Kelas';
require __DIR__ . '/../templates/cetak_atas.php';
?>
<table class="tbl">
  <tr><th class="c" style="width:40px">No</th><th>Nama</th><th class="c">Kelas</th><th class="c">Tanggal Lahir</th></tr>
  <?php foreach ($rows as $i => $m): ?>
    <tr><td class="c"><?= $i + 1 ?></td><td><?= e($m['nama']) ?></td><td class="c"><?= e($m['kelas']) ?></td><td class="c"><?= $m['tanggal_lahir'] ? e(tgl_indo($m['tanggal_lahir'])) : '-' ?></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="4" class="kosong">Belum ada data murid.</td></tr><?php endif; ?>
</table>
<p>Jumlah murid: <b><?= count($rows) ?></b></p>
<?php require __DIR__ . '/../templates/cetak_bawah.php'; ?>
