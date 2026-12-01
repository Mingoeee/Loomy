<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_cek();
    $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'guru'")->execute([(int) $_POST['id']]);
    flash_set('ok', 'Data guru berhasil dihapus.');
    redirect('operator/data_guru.php');
}
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role='guru' AND (nama LIKE ? OR email LIKE ?)"); $st->execute(["%$q%", "%$q%"]); $total = (int) $st->fetchColumn();
[$page, $off, $max] = paginasi($total, 8);
$st = $pdo->prepare("SELECT * FROM users WHERE role='guru' AND (nama LIKE ? OR email LIKE ?) ORDER BY id LIMIT 8 OFFSET $off"); $st->execute(["%$q%", "%$q%"]); $rows = $st->fetchAll();
$role = 'operator'; $judul = 'Data Guru'; $menu = 'data_guru';
require __DIR__ . '/../templates/header.php';
?>
<form class="toolbar" method="get">
  <div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari Nama / Email Guru" aria-label="Cari guru"><?= ikon_cari() ?></div>
  <a class="btn btn-hitam right" href="cetak_guru.php?q=<?= urlencode($q) ?>" target="_blank" rel="noopener">🖨 Cetak Data Guru</a>
  <a class="btn btn-main" href="tambah_guru.php">+ Tambah Guru</a>
</form>
<div class="table" style="--cols:50px 1.3fr 1.6fr 1.1fr 1.2fr 170px">
  <div class="trow thead"><span>No</span><span>Nama</span><span>Email</span><span>Telepon</span><span>Jabatan</span><span>Aksi</span></div>
  <?php foreach ($rows as $i => $g): ?>
    <div class="trow"><span><?= $off + $i + 1 ?></span><span><?= e($g['nama']) ?></span><span><?= e($g['email']) ?></span><span><?= e($g['telepon'] ?: '-') ?></span><span><?= e($g['jabatan'] ?: '-') ?></span>
      <span class="acts"><a class="btn btn-ok sm" href="ubah_guru.php?id=<?= (int) $g['id'] ?>">Ubah</a><?= form_hapus($g['id'], 'Hapus data guru ' . $g['nama'] . '? Akun guru ini tidak bisa lagi masuk ke sistem.') ?></span></div>
  <?php endforeach; if (!$rows): ?><div class="empty">Belum ada data guru.</div><?php endif; ?>
</div>
<?= pager($page, $max) ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
