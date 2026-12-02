<?php
require_once __DIR__ . '/../config/koneksi.php';
if (is_post()) {
    csrf_cek();
    if (($_POST['aksi'] ?? '') === 'ganti') unset($_SESSION['murid_id']);
    if (($_POST['aksi'] ?? '') === 'pilih') {
        $st = $pdo->prepare('SELECT id FROM murid WHERE id = ?'); $st->execute([(int) ($_POST['id'] ?? 0)]);
        if ($r = $st->fetch()) $_SESSION['murid_id'] = (int) $r['id'];
    }
    redirect('murid/murid_home.php');
}
$m = murid_aktif();
if (!$m) unset($_SESSION['murid_id']);
$daftar = $m ? [] : $pdo->query('SELECT id, nama, kelas FROM murid ORDER BY nama')->fetchAll();
$role = 'murid'; $judul = 'Beranda';
require __DIR__ . '/../templates/header.php';
$mascot = e(aset('images/murid/mascot.svg'));
?>
<img class="mascot" src="<?= $mascot ?>" alt="">
<?php if ($m): ?>
  <h2 class="m-title">Halo, <?= e($m['nama']) ?>! 🎉</h2><p class="m-sub">Mau main apa hari ini?</p>
  <div class="m-grid">
    <a class="m-card c1" href="murid_materi.php"><span class="emoji">📚</span><h3>Belajar</h3><p>Huruf, Angka, Warna</p></a>
    <a class="m-card c2" href="murid_kuis.php"><span class="emoji">⭐</span><h3>Kuis</h3><p>Ayo tebak!</p></a>
    <a class="m-card c3" href="murid_jadwal.php"><span class="emoji">📅</span><h3>Jadwal</h3><p>Kapan belajar?</p></a>
  </div>
  <form method="post" style="text-align:center"><?= csrf_field() ?><input type="hidden" name="aksi" value="ganti">
    <button class="m-link" style="background:none;border:0;font:inherit;cursor:pointer;margin:30px auto 0" type="submit">Bukan <?= e($m['nama']) ?>? Ganti nama</button></form>
  <a class="m-link" href="<?= e(url('auth/login.php')) ?>">Masuk sebagai Guru / Operator</a>
<?php else: ?>
  <h2 class="m-title">Siapa namamu?</h2>
  <?php if ($daftar): ?>
    <form method="post" class="pick"><?= csrf_field() ?><input type="hidden" name="aksi" value="pilih">
      <?php foreach ($daftar as $d): ?><button type="submit" name="id" value="<?= (int) $d['id'] ?>"><?= e($d['nama']) ?><small><?= e($d['kelas']) ?></small></button><?php endforeach; ?>
    </form>
  <?php else: ?><p class="empty-m">Data murid belum diisi. Minta Pak/Bu Guru ya! 🙈</p><?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
