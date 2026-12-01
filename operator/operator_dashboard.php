<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$jml = [
    ['Guru', $pdo->query("SELECT COUNT(*) FROM users WHERE role='guru'")->fetchColumn(), 'data_guru.php'],
    ['Murid', $pdo->query('SELECT COUNT(*) FROM murid')->fetchColumn(), 'data_murid.php'],
    ['Materi', $pdo->query('SELECT COUNT(*) FROM materi')->fetchColumn(), 'materi.php'],
    ['Soal Kuis', $pdo->query('SELECT COUNT(*) FROM soal')->fetchColumn(), 'kuis.php'],
    ['Jadwal Minggu Ini', $pdo->query('SELECT COUNT(*) FROM jadwal WHERE YEARWEEK(tanggal,1)=YEARWEEK(CURDATE(),1)')->fetchColumn(), 'jadwal.php'],
];
$terdekat = $pdo->query('SELECT * FROM jadwal WHERE tanggal >= CURDATE() ORDER BY tanggal, jam_mulai LIMIT 3')->fetchAll();
$terbaru = $pdo->query('SELECT h.nilai,h.status_koreksi,m.nama FROM hasil_kuis h JOIN murid m ON m.id=h.murid_id ORDER BY h.dikerjakan_at DESC LIMIT 3')->fetchAll();
$role = 'operator'; $judul = 'Dashboard'; $menu = 'dashboard';
require __DIR__ . '/../templates/header.php';
?>
<h2 class="greet">Halo, <?= e($USER['nama']) ?></h2>
<div class="stats">
  <?php foreach ($jml as [$l, $v, $h]) echo stat_kartu($l, $v, $h); ?>
</div>
<h3 class="sec">Aksi Cepat</h3>
<div class="quick">
  <a class="btn btn-ok" href="tambah_murid.php">+ Murid</a>
  <a class="btn btn-ok" href="tambah_materi.php">+ Materi</a>
  <a class="btn btn-ok" href="tambah_kuis.php">+ Kuis</a>
  <a class="btn btn-ok" href="tambah_jadwal.php">+ Jadwal</a>
</div>
<div class="two-col">
  <div class="panel"><h3>Jadwal Terdekat</h3>
    <?php foreach ($terdekat as $j): ?>
      <div class="rowline"><b><?= e(hari_singkat($j['tanggal'])) ?> <?= e(jam($j['jam_mulai'])) ?></b><span><?= e($j['judul']) ?></span><span class="muted"><?= e(ucfirst($j['jenis'])) ?></span></div>
    <?php endforeach; if (!$terdekat): ?><p class="empty">Belum ada jadwal mendatang.</p><?php endif; ?>
  </div>
  <div class="panel"><h3>Hasil Kuis Terbaru</h3>
    <?php foreach ($terbaru as $h): ?>
      <div class="rowline"><span class="nm"><?= e($h['nama']) ?></span><b><?= (int) $h['nilai'] ?></b><?= badge_koreksi($h['status_koreksi']) ?></div>
    <?php endforeach; if (!$terbaru): ?><p class="empty">Belum ada hasil kuis.</p><?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
