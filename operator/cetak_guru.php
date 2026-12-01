<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare("SELECT nama, email, telepon, jabatan FROM users WHERE role='guru' AND (nama LIKE ? OR email LIKE ?) ORDER BY nama");
$st->execute(["%$q%", "%$q%"]); $rows = $st->fetchAll();
$judulCetak = 'Data Guru'; $subCetak = $q !== '' ? 'Pencarian: ' . $q : 'Semua Guru';
require __DIR__ . '/../templates/cetak_atas.php';
?>
<table class="tbl">
  <tr><th class="c" style="width:40px">No</th><th>Nama</th><th>Email</th><th class="c">Telepon</th><th>Jabatan</th></tr>
  <?php foreach ($rows as $i => $g): ?>
    <tr><td class="c"><?= $i + 1 ?></td><td><?= e($g['nama']) ?></td><td><?= e($g['email']) ?></td><td class="c"><?= e($g['telepon'] ?: '-') ?></td><td><?= e($g['jabatan'] ?: '-') ?></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="5" class="kosong">Belum ada data guru.</td></tr><?php endif; ?>
</table>
<p>Jumlah guru: <b><?= count($rows) ?></b></p>
<?php require __DIR__ . '/../templates/cetak_bawah.php'; ?>
