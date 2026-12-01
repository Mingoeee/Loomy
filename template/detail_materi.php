<?php
/* templates/detail_materi.php - tampilan "Lihat" materi (operator & guru). Butuh $role, $menu, $kembali */
$st = $pdo->prepare('SELECT * FROM materi WHERE id = ?'); $st->execute([(int) ($_GET['id'] ?? 0)]); $m = $st->fetch();
if (!$m) { flash_set('err', 'Materi tidak ditemukan.'); redirect($role . '/' . $kembali); }
$judul = 'Materi';
require __DIR__ . '/header.php';
$t = tokens($m['konten']);
?>
<div class="detail">
  <h3><?= e($m['judul']) ?> <span class="badge"><?= e(ucfirst($m['kategori'])) ?></span></h3>
  <div class="mprev">
    <?php if ($m['kategori'] === 'warna'): ?>
      <div class="swatches big"><?php foreach ($t as $c): ?><figure><i style="background:<?= e(warna_hex($c)) ?>"></i><figcaption><?= e($c) ?></figcaption></figure><?php endforeach; ?></div>
    <?php else: ?><div class="glyphs big"><?= e(implode(' ', $t)) ?></div><?php endif; ?>
  </div>
  <?php if ($m['gambar']): ?><img class="mimg" src="<?= e(url($m['gambar'])) ?>" alt="Gambar materi <?= e($m['judul']) ?>"><?php endif; ?>
  <?php if ($m['audio']): ?><audio controls src="<?= e(url($m['audio'])) ?>"></audio><?php endif; ?>
  <p style="margin-top:20px"><a class="btn btn-main" href="<?= e($kembali) ?>">&laquo; Kembali</a></p>
</div>
<?php require __DIR__ . '/footer.php'; ?>
