<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/warna.php';
$USER = wajib_role('operator');
$materiId = (int) ($_GET['id'] ?? $_POST['materi_id'] ?? 0);
warna_siapkan($pdo);

if (is_post()) {
    csrf_cek();
    $id    = (int) ($_POST['id'] ?? 0);
    $aksi  = $_POST['aksi'] ?? '';
    $balik = 'operator/kelola_warna.php' . ($materiId ? '?id=' . $materiId : '');

    $st = $pdo->prepare('SELECT * FROM warna_item WHERE id = ?'); $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash_set('err', 'Data warna tidak ditemukan.'); redirect($balik); }
    // setelah disimpan, tetap berada di warna yang sama
    $balik = 'operator/kelola_warna.php?' . http_build_query(array_filter(['id' => $materiId, 'k' => (int) $row['urutan']]));

    // ---- Kembalikan ke isi bawaan ----
    if ($aksi === 'reset') {
        $def = warna_default()[$row['urutan'] - 1] ?? null;
        if ($def) {
            $pdo->prepare('UPDATE warna_item SET kata = ?, warna = ?, tepi = ? WHERE id = ?')
                ->execute([$def['kata'], $def['warna'], $def['tepi'], $id]);
            flash_set('ok', 'Warna nomor ' . $row['urutan'] . ' dikembalikan ke isi bawaan.');
        }
        redirect($balik);
    }

    // ---- Simpan perubahan ----
    if ($aksi === 'simpan') {
        $kata  = mb_substr(trim($_POST['kata'] ?? ''), 0, 30);
        $warna = strtolower(trim($_POST['warna'] ?? ''));
        if ($kata === '')                                  flash_set('err', 'Nama warna wajib diisi.');
        elseif (!preg_match('/^#[0-9a-f]{6}$/', $warna))   flash_set('err', 'Warna tidak valid.');
        else {
            $pdo->prepare('UPDATE warna_item SET kata = ?, warna = ?, tepi = ? WHERE id = ?')
                ->execute([$kata, $warna, warna_tepi($warna), $id]);
            flash_set('ok', 'Warna nomor ' . $row['urutan'] . ' berhasil disimpan.');
        }
        redirect($balik);
    }
    redirect($balik);
}

$rows = warna_baris($pdo);
$mulai = max(1, min(count($rows), (int) ($_GET['k'] ?? 1))) - 1;   // warna yang pertama tampil (0 = warna 1)
$role = 'operator'; $judul = 'Ubah Isi Warna'; $menu = 'materi';
require __DIR__ . '/../template/header.php';
?>
<style>
  .hbar   { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin: 6px 0 14px; }

  /* ===== Penggeser (satu warna per layar) ===== */
  .hnav   { display: flex; gap: 12px; align-items: center; justify-content: center; max-width: 720px; margin: 0 0 14px; flex-wrap: wrap; }
  .hnav .pos { font-weight: 700; min-width: 130px; text-align: center; }
  .hwrap  { max-width: 720px; }

  .hrow   { background: #fff5f1; border: 1px solid #000; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; gap: 12px; }
  .hrow[hidden] { display: none; }
  .hrow .top  { display: flex; gap: 14px; align-items: center; }
  .hrow .sw   { width: 130px; height: 130px; border-radius: 6px; border: 4px solid; flex: none; }
  .hrow .no   { font-weight: 700; font-size: 1.2rem; }
  .hrow label { font-size: .9rem; font-weight: 700; display: block; margin-bottom: 3px; }
  .hrow input[type=text] { width: 100%; padding: 8px 10px; border: 1px solid #000; border-radius: 10px; background: #fff; font: inherit; }
  .hrow input[type=color] { width: 90px; height: 44px; padding: 2px; border: 1px solid #000; border-radius: 10px; background: #fff; cursor: pointer; }
  .hrow .acts { display: flex; gap: 8px; justify-content: space-between; }
</style>

<div class="hbar">
  <a class="btn btn-main" href="materi.php">&laquo; Kembali</a>
  <?php if ($materiId): ?><a class="btn btn-main" href="ubah_materi.php?id=<?= $materiId ?>">Ubah judul / kategori</a><?php endif; ?>
  <a class="btn btn-main" href="<?= e(url('murid/BelajarWarna.php?dari=operator')) ?>" target="_blank" rel="noopener">Lihat hasil di halaman murid</a>
</div>
<div class="hnav">
  <button class="btn btn-main" type="button" id="hPrev">&laquo; Sebelumnya</button>
  <span class="pos" id="hPos"></span>
  <button class="btn btn-main" type="button" id="hNext">Berikutnya &raquo;</button>
</div>

<div class="hwrap" id="hWrap">
  <?php foreach ($rows as $r): ?>
  <form class="hrow" method="post" hidden>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
    <input type="hidden" name="materi_id" value="<?= $materiId ?>">
    <div class="top">
      <div class="sw" style="background:<?= e($r['warna']) ?>;border-color:<?= e($r['tepi']) ?>"></div>
      <div class="no">Warna <?= (int) $r['urutan'] ?></div>
    </div>
    <div><label for="k<?= (int) $r['id'] ?>">Nama warna</label><input id="k<?= (int) $r['id'] ?>" type="text" name="kata" maxlength="30" value="<?= e($r['kata']) ?>" required></div>
    <div><label for="w<?= (int) $r['id'] ?>">Pilih warna</label><input id="w<?= (int) $r['id'] ?>" class="pw" type="color" name="warna" value="<?= e($r['warna']) ?>"></div>
    <div class="acts">
      <button class="btn btn-ok sm" type="submit" name="aksi" value="simpan">Simpan</button>
      <button class="btn sm" type="submit" name="aksi" value="reset" onclick="return confirm('Kembalikan warna ini ke isi bawaan?')">Kembalikan bawaan</button>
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
    pos.textContent = 'Warna ' + (cur + 1) + ' dari ' + cards.length;
  }
  document.getElementById('hPrev').onclick = function () { tampil(cur - 1); };
  document.getElementById('hNext').onclick = function () { tampil(cur + 1); };

  // Pratinjau langsung saat warna dipilih (garis tepi dibuat lebih gelap, sama seperti di server)
  function gelap(hex) {
    var h = hex.replace('#', '');
    var c = [0, 2, 4].map(function (i) { return Math.round(parseInt(h.substr(i, 2), 16) * 0.75); });
    return '#' + c.map(function (v) { return ('0' + v.toString(16)).slice(-2); }).join('');
  }
  document.querySelectorAll('.hrow .pw').forEach(function (inp) {
    inp.addEventListener('input', function () {
      var sw = inp.closest('.hrow').querySelector('.sw');
      sw.style.background = inp.value; sw.style.borderColor = gelap(inp.value);
    });
  });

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