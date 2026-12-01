<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_cek();
    $pdo->prepare('DELETE FROM murid WHERE id = ?')->execute([(int) $_POST['id']]);
    flash_set('ok', 'Data murid berhasil dihapus.');
    redirect('operator/data_murid.php');
}
$q = trim($_GET['q'] ?? ''); $kelas = $_GET['kelas'] ?? '';
$where = 'WHERE nama LIKE :q'; $par = [':q' => "%$q%"];
if (in_array($kelas, ['TK A', 'TK B'], true)) { $where .= ' AND kelas = :k'; $par[':k'] = $kelas; }
$st = $pdo->prepare("SELECT COUNT(*) FROM murid $where"); $st->execute($par); $total = (int) $st->fetchColumn();
[$page, $off, $max] = paginasi($total, 8);
$st = $pdo->prepare("SELECT * FROM murid $where ORDER BY id LIMIT 8 OFFSET $off"); $st->execute($par); $rows = $st->fetchAll();
$role = 'operator'; $judul = 'Data Murid'; $menu = 'data_murid';
require __DIR__ . '/../templates/header.php';
?>
<form class="toolbar" method="get">
  <div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari Nama Murid" aria-label="Cari nama murid"><?= ikon_cari() ?></div>
  <select name="kelas" data-autosubmit aria-label="Filter kelas">
    <option value="">Kelas : Semua</option>
    <?php foreach (['TK A', 'TK B'] as $k): ?><option <?= $kelas === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
  </select>
  <a class="btn btn-hitam right" href="cetak_murid.php?kelas=<?= urlencode($kelas) ?>" target="_blank" rel="noopener">🖨 Cetak <?= $kelas ? e($kelas) : 'Semua Kelas' ?></a>
  <a class="btn btn-main" href="tambah_murid.php">+ Tambah Murid</a>
</form>
<div class="table" style="--cols:50px 1.5fr 90px 1fr 170px">
  <div class="trow thead"><span>No</span><span>Nama</span><span>Kelas</span><span>Tanggal Lahir</span><span>Aksi</span></div>
  <?php foreach ($rows as $i => $m): ?>
    <div class="trow"><span><?= $off + $i + 1 ?></span><span><?= e($m['nama']) ?></span><span><?= e($m['kelas']) ?></span><span><?= e($m['tanggal_lahir'] ?: '-') ?></span>
      <span class="acts"><a class="btn btn-ok sm" href="ubah_murid.php?id=<?= (int) $m['id'] ?>">Ubah</a><?= form_hapus($m['id'], 'Hapus data murid ini? Hasil kuis murid ini ikut terhapus.') ?></span></div>
  <?php endforeach; if (!$rows): ?><div class="empty">Belum ada data murid.</div><?php endif; ?>
</div>
<?= pager($page, $max) ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
