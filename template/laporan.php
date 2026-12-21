<?php
/* templates/laporan.php - rekap hasil kuis. Butuh $role (operator|guru), $menu */
$q = trim($_GET['q'] ?? ''); $kelas = kelas_filter($_GET['kelas'] ?? '');
$s = $pdo->query('SELECT COUNT(*) n, COALESCE(ROUND(AVG(nilai)),0) rata, COALESCE(SUM(nilai < ' . (int) KKM . '),0) belum FROM hasil_kuis')->fetch();
$where = 'WHERE m.nama LIKE ?'; $par = ["%$q%"];
if ($kelas) { $where .= ' AND m.kelas = ?'; $par[] = $kelas; }
$st = $pdo->prepare("SELECT COUNT(*) FROM hasil_kuis h JOIN murid m ON m.id=h.murid_id $where"); $st->execute($par); $total = (int) $st->fetchColumn();
[$page, $off, $max] = paginasi($total, 5);
$st = $pdo->prepare("SELECT h.id,h.murid_id,h.nilai,h.catatan,h.status_koreksi,h.dikerjakan_at,m.nama,m.kelas FROM hasil_kuis h JOIN murid m ON m.id=h.murid_id $where ORDER BY h.dikerjakan_at DESC LIMIT 5 OFFSET $off");
$st->execute($par); $rows = $st->fetchAll();
$judul = 'Laporan';
$aksiLebar = $role === 'guru' ? '110px' : '200px';
require __DIR__ . '/header.php';
?>
<div class="stats">
  <div class="stat"><span>Rata-rata Nilai</span><b><?= (int) $s['rata'] ?></b></div>
  <div class="stat"><span>Status belum terpenuhi</span><b><?= (int) $s['belum'] ?></b></div>
  <div class="stat"><span>Terpenuhi</span><b><?= (int) $s['n'] - (int) $s['belum'] ?></b></div>
</div>
<form class="toolbar" method="get" style="margin-top:22px">
  <div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari Murid" aria-label="Cari murid"><?= ikon_cari() ?></div>
  <select name="kelas" data-autosubmit aria-label="Filter kelas">
    <option value="">Kelas : Semua</option>
    <?php foreach (['TK A', 'TK B'] as $k): ?><option <?= $kelas === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
  </select>
  <?php if ($role === 'operator'): ?>
    <a class="btn btn-hitam right" href="cetak_laporan.php?kelas=<?= urlencode($kelas) ?>" target="_blank" rel="noopener">🖨 Cetak Raport <?= $kelas ? e($kelas) : 'Semua Kelas' ?></a>
  <?php endif; ?>
</form>
<div class="table" style="--cols:1.4fr 70px 70px 1.1fr 1.5fr 1.6fr <?= $aksiLebar ?>">
  <div class="trow thead"><span>Murid</span><span>Kelas</span><span>Nilai</span><span>Tanggal</span><span>Status</span><span>Catatan Guru</span><span>Aksi</span></div>
  <?php foreach ($rows as $h): ?>
    <div class="trow"><span><?= e($h['nama']) ?></span><span><?= e($h['kelas']) ?></span><span><?= (int) $h['nilai'] ?></span><span><?= e(tgl_indo($h['dikerjakan_at'])) ?></span><span><?= badge_kkm((int) $h['nilai']) ?></span><span title="<?= e($h['catatan']) ?>"><?= $h['status_koreksi'] === 'belum' ? '<small>(belum dikoreksi)</small>' : e(ringkas_teks($h['catatan'], 60)) ?></span>
      <span><?= $role === 'guru'
        ? '<a class="btn btn-info sm" href="guru_koreksi.php?id=' . (int) $h['id'] . '">Koreksi</a>'
        : '<span class="acts"><a class="btn btn-info sm" href="detail_laporan.php?id=' . (int) $h['id'] . '">Detail</a><a class="btn btn-hitam sm" target="_blank" rel="noopener" href="cetak_laporan.php?murid_id=' . (int) $h['murid_id'] . '">🖨 Raport</a></span>' ?></span></div>
  <?php endforeach; if (!$rows): ?><div class="empty">Belum ada hasil kuis.</div><?php endif; ?>
</div>
<?= pager($page, $max) ?>
<?php require __DIR__ . '/footer.php'; ?>
