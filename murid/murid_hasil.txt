<?php
require_once __DIR__ . '/../config/koneksi.php';
$murid = wajib_murid();
$st = $pdo->prepare('SELECT * FROM hasil_kuis WHERE id = ? AND murid_id = ?'); $st->execute([(int) ($_GET['id'] ?? 0), $murid['id']]); $h = $st->fetch();
if (!$h) redirect('murid/murid_kuis.php');
$st = $pdo->prepare('SELECT j.benar, s.pertanyaan FROM jawaban_kuis j JOIN soal s ON s.id=j.soal_id WHERE j.hasil_id = ? ORDER BY j.id'); $st->execute([$h['id']]); $rinci = $st->fetchAll();
$role = 'murid'; $judul = 'Hasil Kuis';
require __DIR__ . '/../templates/header.php';
$lulus = $h['nilai'] >= KKM;
?>
<div class="q-card result" data-hasil="<?= (int) $h['nilai'] ?>" data-kkm="<?= KKM ?>">
  <div class="stars"><?= str_repeat('⭐', max(1, (int) round($h['nilai'] / 20))) ?></div>
  <h2 class="q-text"><?= $lulus ? 'Hebat sekali!' : 'Ayo coba lagi ya!' ?></h2>
  <p class="score"><?= (int) $h['nilai'] ?></p>
  <ul class="hasil-list"><?php foreach ($rinci as $r): ?><li><?= $r['benar'] ? '✅' : '❌' ?> <?= e($r['pertanyaan']) ?></li><?php endforeach; ?></ul>
  <div class="acts"><a class="m-btn" href="murid_kuis.php">Main lagi</a><a class="m-btn ghost" href="murid_home.php">🏠 Beranda</a></div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
