<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_cek();
    $pdo->prepare('DELETE FROM jadwal WHERE id = ?')->execute([(int) $_POST['id']]);
    flash_set('ok', 'Jadwal berhasil dihapus.');
    redirect('operator/jadwal.php');
}
$q = trim($_GET['q'] ?? ''); $kelas = kelas_filter($_GET['kelas'] ?? '');
$where = 'WHERE judul LIKE ?'; $par = ["%$q%"];
if ($kelas) { $where .= " AND (kelas = ? OR kelas = 'Semua')"; $par[] = $kelas; }   // jadwal "Semua" berlaku untuk tiap kelas
$st = $pdo->prepare("SELECT COUNT(*) FROM jadwal $where"); $st->execute($par); $total = (int) $st->fetchColumn();
[$page, $off, $max] = paginasi($total, 8);
$st = $pdo->prepare("SELECT * FROM jadwal $where ORDER BY tanggal, jam_mulai LIMIT 8 OFFSET $off"); $st->execute($par); $rows = $st->fetchAll();
$role = 'operator'; $judul = 'Jadwal'; $menu = 'jadwal';
require __DIR__ . '/../templates/header.php';
?>
<form class="toolbar" method="get">
  <div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari Jadwal" aria-label="Cari jadwal"><?= ikon_cari() ?></div>
  <select name="kelas" data-autosubmit aria-label="Filter kelas">
    <option value="">Kelas : Semua</option>
    <?php foreach (['TK A', 'TK B'] as $k): ?><option <?= $kelas === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
  </select>
  <a class="btn btn-hitam right" href="cetak_jadwal.php?kelas=<?= urlencode($kelas) ?>" target="_blank" rel="noopener">🖨 Cetak <?= $kelas ? e($kelas) : 'Semua Kelas' ?></a>
  <a class="btn btn-main" href="tambah_jadwal.php">+ Tambah Jadwal</a>
</form>
<div class="table" style="--cols:50px 1.5fr 1fr 90px 1.3fr 170px">
  <div class="trow thead"><span>No</span><span>Judul</span><span>Jenis</span><span>Kelas</span><span>Tanggal</span><span>Aksi</span></div>
  <?php foreach ($rows as $i => $j): ?>
    <div class="trow"><span><?= $off + $i + 1 ?></span><span><?= e($j['judul']) ?></span><span><?= e(ucfirst($j['jenis'])) ?></span><span><?= e($j['kelas']) ?></span><span><?= e(tgl_indo($j['tanggal'])) ?></span>
      <span class="acts"><a class="btn btn-ok sm" href="ubah_jadwal.php?id=<?= (int) $j['id'] ?>">Ubah</a><?= form_hapus($j['id'], 'Hapus jadwal ini? Soal kuis pada jadwal ini ikut terhapus.') ?></span></div>
  <?php endforeach; if (!$rows): ?><div class="empty">Belum ada jadwal.</div><?php endif; ?>
</div>
<?= pager($page, $max) ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
