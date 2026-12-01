<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
$jml = [
    ['Jumlah Murid', $pdo->query('SELECT COUNT(*) FROM murid')->fetchColumn(), 'guru_murid.php'],
    ['Materi', $pdo->query('SELECT COUNT(*) FROM materi')->fetchColumn(), 'guru_materi.php'],
    ['Kuis Aktif', $pdo->query("SELECT COUNT(*) FROM jadwal WHERE jenis='kuis'")->fetchColumn(), 'guru_jadwal.php?jenis=kuis&periode=semua'],
];
$terbaru = $pdo->query('SELECT h.id,h.nilai,h.status_koreksi,m.nama FROM hasil_kuis h JOIN murid m ON m.id=h.murid_id ORDER BY h.dikerjakan_at DESC LIMIT 3')->fetchAll();
$role = 'guru'; $judul = 'Dashboard'; $menu = 'dashboard';
require __DIR__ . '/../templates/header.php';
?>
<h2 class="greet">Halo, <?= e($USER['nama']) ?></h2>
<div class="stats">
  <?php foreach ($jml as [$l, $v, $h]) echo stat_kartu($l, $v, $h); ?>
</div>
<h3 class="sec">Hasil Kuis Terbaru</h3>
<div class="panel" style="min-height:0">
  <?php foreach ($terbaru as $h): ?>
    <a class="rowline click" href="guru_koreksi.php?id=<?= (int) $h['id'] ?>"><span class="nm"><?= e($h['nama']) ?></span><b><?= (int) $h['nilai'] ?></b><?= badge_koreksi($h['status_koreksi']) ?></a>
  <?php endforeach; if (!$terbaru): ?><p class="empty">Belum ada hasil kuis.</p><?php endif; ?>
</div>
<p class="muted" style="margin-top:8px">Klik salah satu baris untuk memeriksa dan mengoreksi hasil kuis.</p>
<?php require __DIR__ . '/../templates/footer.php'; ?>
