<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
$jenis = in_array($_GET['jenis'] ?? '', ['belajar', 'kuis'], true) ? $_GET['jenis'] : '';
$per = in_array($_GET['periode'] ?? '', ['minggu', 'bulan', 'semua'], true) ? $_GET['periode'] : 'minggu';
$kelas = kelas_filter($_GET['kelas'] ?? '');
$where = 'WHERE 1=1'; $par = [];
if ($kelas) { $where .= " AND (kelas = ? OR kelas = 'Semua')"; $par[] = $kelas; }
if ($jenis) { $where .= ' AND jenis = ?'; $par[] = $jenis; }
if ($per === 'minggu') $where .= ' AND YEARWEEK(tanggal,1)=YEARWEEK(CURDATE(),1)';
if ($per === 'bulan') $where .= ' AND YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())';
$st = $pdo->prepare("SELECT COUNT(*) FROM jadwal $where"); $st->execute($par); $total = (int) $st->fetchColumn();
[$page, $off, $max] = paginasi($total, 8);
$st = $pdo->prepare("SELECT * FROM jadwal $where ORDER BY tanggal, jam_mulai LIMIT 8 OFFSET $off"); $st->execute($par); $rows = $st->fetchAll();
$role = 'guru'; $judul = 'Jadwal'; $menu = 'jadwal';
require __DIR__ . '/../templates/header.php';
?>
<div class="info-bar"><span class="ic">!</span> Jadwal dikelola oleh Operator. Anda dapat melihat jadwal belajar dan kuis.</div>
<form class="toolbar" method="get">
  <div class="chips">
    <?php foreach (['' => 'Semua', 'belajar' => 'Belajar', 'kuis' => 'Kuis'] as $v => $t): ?>
      <button class="chip <?= $jenis === $v ? 'on' : '' ?>" name="jenis" value="<?= $v ?>" type="submit"><?= $t ?></button>
    <?php endforeach; ?>
  </div>
  <select name="kelas" class="right" data-autosubmit aria-label="Filter kelas">
    <option value="">Kelas : Semua</option>
    <?php foreach (['TK A', 'TK B'] as $k): ?><option <?= $kelas === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
  </select>
  <select name="periode" data-autosubmit aria-label="Periode">
    <?php foreach (['minggu' => 'Minggu Ini', 'bulan' => 'Bulan Ini', 'semua' => 'Semua'] as $v => $t): ?><option value="<?= $v ?>" <?= $per === $v ? 'selected' : '' ?>><?= $t ?></option><?php endforeach; ?>
  </select>
</form>
<div class="table" style="--cols:50px 1.6fr 1fr 90px 1.4fr 1.2fr">
  <div class="trow thead"><span>No</span><span>Judul</span><span>Jenis</span><span>Kelas</span><span>Tanggal</span><span>Waktu</span></div>
  <?php foreach ($rows as $i => $j): ?>
    <div class="trow"><span><?= $off + $i + 1 ?></span><span><?= e($j['judul']) ?></span><span><?= badge_jenis($j['jenis']) ?></span><span><?= e($j['kelas']) ?></span><span><?= e(tgl_indo($j['tanggal'])) ?></span><span><?= e(jam($j['jam_mulai'])) ?> - <?= e(jam($j['jam_selesai'])) ?></span></div>
  <?php endforeach; if (!$rows): ?><div class="empty">Tidak ada jadwal pada pilihan ini.</div><?php endif; ?>
</div>
<?= pager($page, $max) ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
