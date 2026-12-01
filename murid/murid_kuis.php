<?php
require_once __DIR__ . '/../config/koneksi.php';
$murid = wajib_murid();
$st = $pdo->prepare("SELECT j.*, (SELECT COUNT(*) FROM soal s WHERE s.jadwal_id=j.id) n FROM jadwal j WHERE j.jenis='kuis' AND (j.kelas='Semua' OR j.kelas=?) ORDER BY j.tanggal, j.jam_mulai");
$st->execute([$murid['kelas']]); $ks = $st->fetchAll();
$role = 'murid'; $judul = 'Kuis';
require __DIR__ . '/../templates/header.php';
?>
<h2 class="m-title">Ayo main kuis! ⭐</h2>
<?php if ($ks): ?>
<div class="m-grid">
  <?php foreach ($ks as $i => $j):
    $buka = $j['n'] > 0 && (!STRICT_JADWAL || $j['tanggal'] <= date('Y-m-d')); ?>
    <div class="m-card c<?= $i % 2 ? 4 : 2 ?>"><span class="emoji">⭐</span><h3><?= e($j['judul']) ?></h3><p><?= e(tgl_indo($j['tanggal'])) ?></p><p><?= (int) $j['n'] ?> soal</p>
      <?php if ($buka): ?><a class="m-btn" href="murid_kerjakan.php?id=<?= (int) $j['id'] ?>">Mulai!</a>
      <?php else: ?><button class="m-btn" disabled><?= $j['n'] ? 'Belum waktunya' : 'Belum ada soal' ?></button><?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
<?php else: ?><p class="empty-m">Belum ada kuis. 🙈</p><?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
