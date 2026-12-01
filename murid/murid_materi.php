<?php
require_once __DIR__ . '/../config/koneksi.php';
$murid = wajib_murid();
$KAT = ['huruf' => ['Huruf', '🔤', 'c1'], 'angka' => ['Angka', '🔢', 'c2'], 'warna' => ['Warna', '🎨', 'c3']];
$kat = $_GET['kat'] ?? '';
$rows = [];
if (isset($KAT[$kat])) { $st = $pdo->prepare('SELECT * FROM materi WHERE kategori = ? ORDER BY id'); $st->execute([$kat]); $rows = $st->fetchAll(); }
$role = 'murid'; $judul = 'Belajar';
require __DIR__ . '/../templates/header.php';
?>
<?php if (!isset($KAT[$kat])): ?>
  <h2 class="m-title">Mau belajar apa?</h2>
  <div class="m-grid">
    <?php foreach ($KAT as $k => [$t, $em, $c]): ?><a class="m-card <?= $c ?>" href="?kat=<?= $k ?>"><span class="emoji"><?= $em ?></span><h3><?= $t ?></h3></a><?php endforeach; ?>
  </div>
<?php else: ?>
  <h2 class="m-title"><?= e($KAT[$kat][0]) ?></h2><p class="m-sub">Sentuh kotaknya untuk mendengar!</p>
  <?php foreach ($rows as $m): ?>
    <section class="m-sec"><h3><?= e($m['judul']) ?></h3>
      <div class="tiles">
        <?php foreach (tokens($m['konten']) as $t): ?>
          <?php if ($kat === 'warna'): ?><button type="button" class="tile w" data-suara="<?= e($t) ?>" style="background:<?= e(warna_hex($t)) ?>"><?= e($t) ?></button>
          <?php else: ?><button type="button" class="tile" data-suara="<?= e($t) ?>"><?= e($t) ?></button><?php endif; ?>
        <?php endforeach; ?>
      </div>
      <?php if ($m['gambar']): ?><img src="<?= e(url($m['gambar'])) ?>" alt="Gambar <?= e($m['judul']) ?>"><?php endif; ?>
      <?php if ($m['audio']): ?><audio controls src="<?= e(url($m['audio'])) ?>"></audio><?php endif; ?>
    </section>
  <?php endforeach; if (!$rows): ?><p class="empty-m">Materi belum tersedia. 🙈</p><?php endif; ?>
  <p style="text-align:center"><a class="m-btn ghost" href="murid_materi.php">⬅ Kembali</a></p>
<?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
