<?php
require_once __DIR__ . '/../config/koneksi.php';
$murid = wajib_murid();
$st = $pdo->prepare("SELECT * FROM jadwal WHERE (kelas = 'Semua' OR kelas = ?) AND (tanggal >= CURDATE() OR YEARWEEK(tanggal,1)=YEARWEEK(CURDATE(),1)) ORDER BY tanggal, jam_mulai");
$st->execute([$murid['kelas']]); $rows = $st->fetchAll();
$role = 'murid'; $judul = 'Jadwal';
require __DIR__ . '/../templates/header.php';
?>
<h2 class="m-title">Jadwal belajar 📅</h2>
<?php if ($rows): ?>
<div class="j-list">
  <?php foreach ($rows as $j): $hari = $j['tanggal'] === date('Y-m-d'); ?>
    <div class="j-item <?= $hari ? 'today' : '' ?>"><span class="emoji"><?= $j['jenis'] === 'kuis' ? '⭐' : '📚' ?></span>
      <div><h3><?= e($j['judul']) ?></h3><p><?= $hari ? 'Hari ini' : e(tgl_indo($j['tanggal'])) ?> &bull; <?= e(jam($j['jam_mulai'])) ?> - <?= e(jam($j['jam_selesai'])) ?></p></div></div>
  <?php endforeach; ?>
</div>
<?php else: ?><p class="empty-m">Belum ada jadwal. 🙈</p><?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
