<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
if (is_post() && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_cek();
    $id = (int) $_POST['id'];
    $st = $pdo->prepare('SELECT gambar, audio FROM materi WHERE id = ?'); $st->execute([$id]);
    if ($r = $st->fetch()) { hapus_file($r['gambar']); hapus_file($r['audio']); }
    $pdo->prepare('DELETE FROM materi WHERE id = ?')->execute([$id]);
    flash_set('ok', 'Materi berhasil dihapus.');
    redirect('operator/materi.php');
}
$q = trim($_GET['q'] ?? '');
// catatan: dengan EMULATE_PREPARES=false, satu nama parameter tidak boleh dipakai berulang -> gunakan tanda tanya (?)
$st = $pdo->prepare('SELECT * FROM materi WHERE judul LIKE ? OR kategori LIKE ? OR konten LIKE ? ORDER BY kategori, id');
$st->execute(["%$q%", "%$q%", "%$q%"]); $rows = $st->fetchAll();
$role = 'operator'; $judul = 'Materi'; $menu = 'materi';
require __DIR__ . '/../template/header.php';
?>
<form class="toolbar" method="get">
  <div class="search"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari Materi" aria-label="Cari materi"><?= ikon_cari() ?></div>
  <a class="btn btn-main right" href="tambah_materi.php">+ Tambah Materi</a>
</form>
<div class="cards">
  <?php foreach ($rows as $m):
    // Kategori Huruf / Angka / Warna punya halaman sendiri:
    //   Lihat -> Huruf & Angka: pilihan (Mengenal / Menulis); Warna: langsung halaman belajar warna murid.
    //   Ubah  -> atur isi tiap kartu / warna.
    $kat = strtolower(trim($m['kategori']));
    $lihatMap = ['huruf' => 'lihat_huruf.php', 'angka' => 'lihat_angka.php', 'warna' => url('murid/BelajarWarna.php?dari=operator')];
    $lihat = $lihatMap[$kat] ?? 'lihat_materi.php?id=' . (int) $m['id'];
    $ubah  = in_array($kat, ['huruf', 'angka', 'warna'], true) ? 'kelola_' . $kat . '.php?id=' . (int) $m['id'] : 'ubah_materi.php?id=' . (int) $m['id'];
    $aksi = '<a class="btn btn-ok sm" href="' . $lihat . '">Lihat</a>' .
      '<div class="macts"><a class="btn btn-info sm" href="' . $ubah . '">Ubah</a>' . form_hapus($m['id'], 'Hapus materi ini?') . '</div>';
    echo kartu_materi($m, $aksi);
  endforeach; if (!$rows): ?><div class="empty" style="grid-column:1/-1">Materi belum tersedia.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../template/footer.php'; ?>