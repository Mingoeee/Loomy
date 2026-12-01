<?php
require_once __DIR__ . '/../config/koneksi.php';
$murid = wajib_murid();
$jid = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM jadwal WHERE id = ? AND jenis = 'kuis' AND (kelas = 'Semua' OR kelas = ?)"); $st->execute([$jid, $murid['kelas']]); $jadwal = $st->fetch();
if (!$jadwal || (STRICT_JADWAL && $jadwal['tanggal'] > date('Y-m-d'))) redirect('murid/murid_kuis.php');
$st = $pdo->prepare('SELECT * FROM soal WHERE jadwal_id = ? ORDER BY id'); $st->execute([$jid]); $soal = $st->fetchAll();
if (!$soal) redirect('murid/murid_kuis.php');

$jwb = []; $err = '';
if (is_post()) {
    csrf_cek();
    $jwb = $_POST['j'] ?? [];
    foreach ($soal as $s) if (!in_array($jwb[$s['id']] ?? '', ['A', 'B', 'C'], true)) $err = 'Jawab semua soal dulu ya!';   // validasi kelengkapan
    if (!$err) {
        $benar = 0; $detail = [];
        foreach ($soal as $s) { $ok = $jwb[$s['id']] === $s['jawaban_benar']; $benar += $ok ? 1 : 0; $detail[] = [$s['id'], $jwb[$s['id']], $ok ? 1 : 0]; }
        $nilai = (int) round($benar / count($soal) * 100);
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO hasil_kuis (murid_id, jadwal_id, nilai) VALUES (?,?,?)')->execute([$murid['id'], $jid, $nilai]);
        $hid = (int) $pdo->lastInsertId();
        $ins = $pdo->prepare('INSERT INTO jawaban_kuis (hasil_id, soal_id, jawaban, benar) VALUES (?,?,?,?)');
        foreach ($detail as $d) $ins->execute([$hid, $d[0], $d[1], $d[2]]);
        $pdo->commit();
        redirect('murid/murid_hasil.php?id=' . $hid);
    }
}
$role = 'murid'; $judul = 'Kuis';
require __DIR__ . '/../templates/header.php';
?>
<h2 class="m-title"><?= e($jadwal['judul']) ?></h2>
<?php if ($err): ?><div class="flash err" role="alert"><?= e($err) ?></div><?php endif; ?>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <?php foreach ($soal as $n => $s): ?>
    <div class="q-card soal-box">
      <p class="q-no">Soal <?= $n + 1 ?> dari <?= count($soal) ?></p>
      <?php if ($s['gambar']): ?><img class="q-img" src="<?= e(url($s['gambar'])) ?>" alt=""><?php endif; ?>
      <h2 class="q-text"><?= e($s['pertanyaan']) ?></h2>
      <div class="opts">
        <?php foreach (['A', 'B', 'C'] as $L): ?>
          <label class="pil o<?= $L ?>"><input type="radio" name="j[<?= (int) $s['id'] ?>]" value="<?= $L ?>" <?= ($jwb[$s['id']] ?? '') === $L ? 'checked' : '' ?>><span class="ot"><?= $L ?>. <?= e($s['pilihan_' . strtolower($L)]) ?></span></label>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
  <p style="text-align:center"><button class="m-btn go" type="submit">Kirim ✔</button></p>
</form>
<?php require __DIR__ . '/../templates/footer.php'; ?>
