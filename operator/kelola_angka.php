<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/angka.php';
$USER = wajib_role('operator');
$materiId  = (int) ($_GET['id'] ?? $_POST['materi_id'] ?? 0);
$dirGambar = realpath(__DIR__ . '/../murid') . '/gambar/';
angka_siapkan($pdo);

// Hanya gambar yang diunggah lewat halaman ini (awalan "angka_") yang boleh dihapus; file bawaan aman.
function hapus_gambar_angka(string $rel, string $dir): void {
    if (strpos($rel, 'gambar/angka_') === 0) {
        $f = $dir . basename($rel);
        if (is_file($f)) @unlink($f);
    }
}

if (is_post()) {
    csrf_cek();
    $id    = (int) ($_POST['id'] ?? 0);
    $aksi  = $_POST['aksi'] ?? '';
    $balik = 'operator/kelola_angka.php' . ($materiId ? '?id=' . $materiId : '');

    $st = $pdo->prepare('SELECT * FROM angka_item WHERE id = ?'); $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash_set('err', 'Data angka tidak ditemukan.'); redirect($balik); }
    // setelah disimpan, tetap berada di kartu yang sama
    $balik = 'operator/kelola_angka.php?' . http_build_query(array_filter(['id' => $materiId, 'k' => (int) $row['urutan']]));

    // ---- Kembalikan ke isi bawaan ----
    if ($aksi === 'reset') {
        $def = angka_default()[$row['urutan'] - 1] ?? null;
        if ($def) {
            hapus_gambar_angka($row['gambar'], $dirGambar);
            $pdo->prepare('UPDATE angka_item SET kata = ?, gambar = ? WHERE id = ?')
                ->execute([$def['kata'], $def['gambar'], $id]);
            flash_set('ok', 'Angka ' . $row['urutan'] . ' dikembalikan ke isi bawaan.');
        }
        redirect($balik);
    }

    // ---- Simpan perubahan ----
    if ($aksi === 'simpan') {
        $kata  = mb_substr(trim($_POST['kata'] ?? ''), 0, 40);
        $err = ''; $gambarBaru = null;

        if ($kata === '') $err = 'Nama objek wajib diisi.';

        if (!$err && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $f = $_FILES['gambar'];
            if ($f['error'] !== UPLOAD_ERR_OK)          $err = 'Gambar gagal diunggah. Coba lagi.';
            elseif ($f['size'] > 2 * 1024 * 1024)       $err = 'Ukuran gambar maksimal 2 MB.';
            else {
                $info = @getimagesize($f['tmp_name']);
                $ext  = $info ? ([IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png'][$info[2]] ?? null) : null;
                if (!$ext) $err = 'Gambar harus berformat .png atau .jpg.';
                else {
                    $nama = 'angka_' . $row['urutan'] . '_' . time() . '.' . $ext;
                    if (move_uploaded_file($f['tmp_name'], $dirGambar . $nama)) $gambarBaru = 'gambar/' . $nama;
                    else $err = 'Gambar tidak bisa disimpan ke folder murid/gambar.';
                }
            }
        }
        if ($err) { flash_set('err', $err); redirect($balik); }

        $pdo->prepare('UPDATE angka_item SET kata = ?, gambar = ? WHERE id = ?')
            ->execute([$kata, $gambarBaru ?? $row['gambar'], $id]);
        if ($gambarBaru) hapus_gambar_angka($row['gambar'], $dirGambar);
        flash_set('ok', 'Angka ' . $row['urutan'] . ' berhasil disimpan.');
        redirect($balik);
    }
    redirect($balik);
}

$rows = angka_baris($pdo);
$mulai = max(1, min(count($rows), (int) ($_GET['k'] ?? 1))) - 1;   // angka yang pertama tampil (0 = angka 1)
$role = 'operator'; $judul = 'Ubah Isi Angka'; $menu = 'materi';
require __DIR__ . '/../template/header.php';
?>
<style>
  .hbar   { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin: 6px 0 14px; }

  /* ===== Penggeser kartu (satu kartu per layar) ===== */
  .hnav   { display: flex; gap: 12px; align-items: center; justify-content: center; max-width: 720px; margin: 0 0 14px; flex-wrap: wrap; }
  .hnav .pos { font-weight: 700; min-width: 130px; text-align: center; }
  .hwrap  { max-width: 720px; }

  .hrow   { background: #fff5f1; border: 1px solid #000; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; gap: 12px; }
  .hrow[hidden] { display: none; }
  .hrow .top  { display: flex; gap: 14px; align-items: center; }
  .hrow .thumb { width: 130px; height: 130px; border-radius: 12px; background: #fff; border: 1px dashed #e8a3b2;
                 display: flex; align-items: center; justify-content: center; overflow: hidden; flex: none; }
  .hrow .thumb img { max-width: 100%; max-height: 100%; object-fit: contain; }
  .hrow .no   { font-weight: 700; font-size: 1.2rem; }
  .hrow .f    { display: flex; gap: 10px; }
  .hrow label { font-size: .9rem; font-weight: 700; display: block; margin-bottom: 3px; }
  .hrow input[type=text] { width: 100%; padding: 8px 10px; border: 1px solid #000; border-radius: 10px; background: #fff; font: inherit; }
  .hrow .acts { display: flex; gap: 8px; justify-content: space-between; }
</style>

<div class="hbar">
  <a class="btn btn-main" href="materi.php">&laquo; Kembali</a>
  <?php if ($materiId): ?><a class="btn btn-main" href="ubah_materi.php?id=<?= $materiId ?>">Ubah judul / kategori</a><?php endif; ?>
  <a class="btn btn-main" href="<?= e(url('murid/BelajarAngka.php?dari=operator')) ?>" target="_blank" rel="noopener">Lihat hasil di halaman murid</a>
</div>
<div class="hnav">
  <button class="btn btn-main" type="button" id="hPrev">&laquo; Sebelumnya</button>
  <span class="pos" id="hPos"></span>
  <button class="btn btn-main" type="button" id="hNext">Berikutnya &raquo;</button>
</div>

<div class="hwrap" id="hWrap">
  <?php foreach ($rows as $r): ?>
  <form class="hrow" method="post" enctype="multipart/form-data" hidden>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
    <input type="hidden" name="materi_id" value="<?= $materiId ?>">
    <div class="top">
      <div class="thumb"><?php if ($r['gambar'] !== ''): ?><img src="<?= e(url('murid/' . $r['gambar'])) ?>" alt="<?= e($r['kata']) ?>"><?php endif; ?></div>
      <div class="no">Angka <?= (int) $r['urutan'] ?></div>
    </div>
    <div class="f">
      <div style="flex:1"><label for="k<?= (int) $r['id'] ?>">Nama objek</label><input id="k<?= (int) $r['id'] ?>" type="text" name="kata" maxlength="40" value="<?= e($r['kata']) ?>" required></div>
    </div>
    <div><label>Ganti gambar (kosongkan kalau tidak diganti)</label><input type="file" name="gambar" accept="image/png,image/jpeg"></div>
    <div class="acts">
      <button class="btn btn-ok sm" type="submit" name="aksi" value="simpan">Simpan</button>
      <button class="btn sm" type="submit" name="aksi" value="reset" onclick="return confirm('Kembalikan angka ini ke isi bawaan?')">Kembalikan bawaan</button>
    </div>
  </form>
  <?php endforeach; ?>
</div>

<script>
(function () {
  var cards = Array.prototype.slice.call(document.querySelectorAll('#hWrap .hrow'));
  var pos = document.getElementById('hPos');
  var cur = <?= (int) $mulai ?>;

  function tampil(n) {
    cur = (n + cards.length) % cards.length;
    cards.forEach(function (c, i) { c.hidden = (i !== cur); });
    pos.textContent = 'Angka ' + (cur + 1) + ' dari ' + cards.length;
  }
  document.getElementById('hPrev').onclick = function () { tampil(cur - 1); };
  document.getElementById('hNext').onclick = function () { tampil(cur + 1); };

  // Panah keyboard (tidak aktif saat sedang mengetik)
  document.addEventListener('keydown', function (e) {
    var t = (e.target.tagName || '').toLowerCase();
    if (t === 'input' || t === 'select' || t === 'textarea') return;
    if (e.key === 'ArrowRight') tampil(cur + 1);
    if (e.key === 'ArrowLeft')  tampil(cur - 1);
  });

  // Geser di layar sentuh
  var x0 = null, wrap = document.getElementById('hWrap');
  wrap.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
  wrap.addEventListener('touchend', function (e) {
    if (x0 === null) return;
    var dx = e.changedTouches[0].clientX - x0; x0 = null;
    if (Math.abs(dx) > 70) tampil(dx < 0 ? cur + 1 : cur - 1);
  });

  tampil(cur);
})();
</script>
<?php require __DIR__ . '/../template/footer.php'; ?>