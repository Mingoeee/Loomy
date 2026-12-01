<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('guru');
$rows = $pdo->query('SELECT * FROM materi ORDER BY kategori, id')->fetchAll();
$role = 'guru'; $judul = 'Materi'; $menu = 'materi';
require __DIR__ . '/../templates/header.php';
?>
<div class="info-bar"><span class="ic">!</span> Materi dikelola oleh Operator. Anda dapat melihat isi materi.</div>
<div class="cards">
  <?php foreach ($rows as $m) echo kartu_materi($m, '<div class="macts" style="justify-content:flex-end"><a class="btn btn-ok sm" href="guru_lihat_materi.php?id=' . (int) $m['id'] . '">Lihat</a></div>');
  if (!$rows): ?><div class="empty" style="grid-column:1/-1">Materi belum tersedia.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>
