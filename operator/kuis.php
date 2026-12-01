<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_cek();
    $id = (int) $_POST['id'];
    $st = $pdo->prepare('SELECT gambar FROM soal WHERE id = ?'); $st->execute([$id]);
    if ($r = $st->fetch()) hapus_file($r['gambar']);
    $pdo->prepare('DELETE FROM soal WHERE id = ?')->execute([$id]);
    flash_set('ok', 'Soal berhasil dihapus.');
    redirect('operator/kuis.php');
}
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare('SELECT COUNT(*) FROM soal WHERE pertanyaan LIKE ?'); $st->execute(["%$q%"]); $total = (int) $st->fetchColumn();
[$page, $off, $max] = paginasi($total, 7);
$st = $pdo->prepare("SELECT s.*, m.kategori FROM soal s LEFT JOIN materi m ON m.id=s.materi_id WHERE s.pertanyaan LIKE ? ORDER BY s.id LIMIT 7 OFFSET $off");
$st->execute(["%$q%"]); $rows = $st->fetchAll();
$semua = (int) $pdo->query('SELECT COUNT(*) FROM soal')->fetchColumn();
$role = 'operator'; $judul = 'Kuis'; $menu = 'kuis';
require __DIR__ . '/../templates/header.php';
?>
<form class="toolbar" method="get">
  <div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari Soal" aria-label="Cari soal"><?= ikon_cari() ?></div>
  <a class="btn btn-main right" href="tambah_kuis.php">+ Tambah Soal</a>
</form>
<div class="table" style="--cols:50px 2fr 1fr 90px 170px">
  <div class="trow thead"><span>No</span><span>Pertanyaan</span><span>Materi</span><span>Jawaban</span><span>Aksi</span></div>
  <?php foreach ($rows as $i => $s): ?>
    <div class="trow"><span><?= $off + $i + 1 ?></span><span><?= e($s['pertanyaan']) ?></span><span><?= $s['kategori'] ? e(ucfirst($s['kategori'])) : '-' ?></span><span><?= e($s['jawaban_benar']) ?></span>
      <span class="acts"><a class="btn btn-ok sm" href="ubah_kuis.php?id=<?= (int) $s['id'] ?>">Ubah</a><?= form_hapus($s['id'], 'Hapus soal ini?') ?></span></div>
  <?php endforeach; if (!$rows): ?><div class="empty">Belum ada soal.</div><?php endif; ?>
</div>
<p class="total muted" style="margin-top:14px">Total <?= $semua ?> soal</p>
<?= pager($page, $max) ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
