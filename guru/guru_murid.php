<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
$q = trim($_GET['q'] ?? ''); $kelas = kelas_filter($_GET['kelas'] ?? '');
$where = 'WHERE nama LIKE ?'; $par = ["%$q%"];
if ($kelas) { $where .= ' AND kelas = ?'; $par[] = $kelas; }
$st = $pdo->prepare("SELECT COUNT(*) FROM murid $where"); $st->execute($par); $total = (int) $st->fetchColumn();
[$page, $off, $max] = paginasi($total, 8);
$st = $pdo->prepare("SELECT * FROM murid $where ORDER BY kelas, nama LIMIT 8 OFFSET $off"); $st->execute($par); $rows = $st->fetchAll();
$role = 'guru'; $judul = 'Data Murid'; $menu = 'murid';
require __DIR__ . '/../templates/header.php';
?>
<div class="info-bar"><span class="ic">!</span> Data murid dikelola oleh Operator. Anda dapat melihat daftar murid.</div>
<form class="toolbar" method="get">
  <div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari Nama Murid" aria-label="Cari nama murid"><?= ikon_cari() ?></div>
  <select name="kelas" data-autosubmit aria-label="Filter kelas">
    <option value="">Kelas : Semua</option>
    <?php foreach (['TK A', 'TK B'] as $k): ?><option <?= $kelas === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
  </select>
</form>
<div class="table" style="--cols:50px 1.6fr 100px 1.2fr">
  <div class="trow thead"><span>No</span><span>Nama</span><span>Kelas</span><span>Tanggal Lahir</span></div>
  <?php foreach ($rows as $i => $m): ?>
    <div class="trow"><span><?= $off + $i + 1 ?></span><span><?= e($m['nama']) ?></span><span><?= e($m['kelas']) ?></span><span><?= $m['tanggal_lahir'] ? e(tgl_indo($m['tanggal_lahir'])) : '-' ?></span></div>
  <?php endforeach; if (!$rows): ?><div class="empty">Belum ada data murid.</div><?php endif; ?>
</div>
<?= pager($page, $max) ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
