<?php
/* murid/kuis.php - tampilan kuis milik tim + data soal dari database.
   Alur: pilih nama (tanpa login) -> pilih kuis (bila lebih dari satu) -> kerjakan -> jawaban tersimpan lewat simpan_kuis.php */
require_once __DIR__ . '/../config/koneksi.php';
$dataMurid = $pdo->query('SELECT id, nama, kelas FROM murid ORDER BY nama')->fetchAll();
$dataKuis = [];
$qSoal = $pdo->prepare('SELECT * FROM soal WHERE jadwal_id = ? ORDER BY id');
foreach ($pdo->query("SELECT * FROM jadwal WHERE jenis = 'kuis' ORDER BY tanggal, jam_mulai") as $j) {
    $qSoal->execute([$j['id']]);
    $daftar = [];
    foreach ($qSoal->fetchAll() as $so) {
        $pil = [];
        foreach (['A', 'B', 'C'] as $L) $pil[] = ['h' => $L, 't' => $so['pilihan_' . strtolower($L)]];
        $daftar[] = ['id' => (int) $so['id'], 'tanya' => $so['pertanyaan'], 'tampilan' => (string) $so['tampilan'],
                     'gambar' => $so['gambar'] ? url($so['gambar']) : null, 'benar' => $so['jawaban_benar'], 'pilihan' => $pil];
    }
    if (!$daftar) continue;                                   // kuis tanpa soal tidak ditampilkan
    $dataKuis[] = ['id' => (int) $j['id'], 'judul' => $j['judul'], 'kelas' => $j['kelas'], 'tanggal' => tgl_indo($j['tanggal']),
                   'buka' => !STRICT_JADWAL || $j['tanggal'] <= date('Y-m-d'), 'soal' => $daftar];
}
$DATA = ['csrf' => csrf_token(), 'murid' => $dataMurid, 'kuis' => $dataKuis];
$JSON = json_encode($DATA, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LOOMY - Kuis</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&display=swap" rel="stylesheet">
<style>

  /* ===== Font Marykate (sama seperti menu.php) ===== */
  @font-face {
    font-family: 'Marykate';
    src: url('fonts/marykate.ttf') format('truetype'),
         url('fonts/Marykate.ttf') format('truetype'),
         url('fonts/marykate.otf') format('opentype'),
         url('fonts/Marykate.otf') format('opentype'),
         url('fonts/MaryKate.ttf') format('truetype'),
         url('fonts/MaryKate.otf') format('opentype');
    font-weight: normal;
    font-style: normal;
    font-display: swap;
  }

  :root {
    --page-bg: #0f1115;      /* sisi gelap kiri-kanan (sama seperti menu) */
    --pad: 20px;

    --latar: #e0fdaa;        /* hijau muda latar kuis */
    --opsi: #ecf8d4;         /* isi kotak jawaban */
    --garis: #6b7b53;        /* garis kotak jawaban */
    --bayang: rgba(100, 120, 60, 0.35);
    --teks: #000;
    --pink: #e8507f;
    --oranye: #f07f2a;
    --navy: #1b2a41;
    --shadow: #2b2b2b;
    --font: 'Marykate', 'Fredoka', sans-serif;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }

  body {
    display: grid;
    place-items: center;
    overflow: hidden;
    background: var(--page-bg);
    font-family: var(--font);
  }

  /* Panggung 16:10, ukurannya menyesuaikan jendela */
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 16 / 10;
    container-type: size;
    overflow: hidden;
    background: var(--latar);
  }

  .screen { position: absolute; inset: 0; display: none; }
  .screen.active { display: block; }

  /* ===== Teks soal (kiri atas) ===== */
  .tanya {
    position: absolute;
    left: 8.6cqw;
    top: 13cqh;
    right: 6cqw;
    font-size: 4.4cqh;
    line-height: 1.3;
    color: var(--teks);
    text-shadow: 0.25cqh 0.25cqh 0 rgba(0, 0, 0, 0.25);
  }
  .tanya::before { content: '•'; margin-right: 1.2cqw; }

  /* ===== Kotak gambar di kiri (warna / benda) ===== */
  .kotak {
    position: absolute;
    left: 15cqw;
    top: 30.5cqh;
    width: 28cqw;
    height: 45cqh;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1cqh solid var(--garis);
    box-shadow: inset -1cqw -1.2cqh 0 rgba(0, 0, 0, 0.07);
  }
  /* Kotak warna: isi dan garis tepinya dari warna soal */
  .kotak.warna {
    background: var(--c);
    border-color: color-mix(in srgb, var(--c) 70%, #000);
  }
  /* Kotak berisi benda / huruf */
  .kotak.benda {
    background: var(--opsi);
    border-radius: 1.4cqh;
    font-size: 17cqh;
    line-height: 1.1;
    color: #6b3a1e;
    text-align: center;
  }

  /* ===== Pilihan jawaban (kanan) ===== */
  .pilihan {
    position: absolute;
    left: 55cqw;
    top: 33.6cqh;
    width: 34.5cqw;
    display: flex;
    flex-direction: column;
    gap: 3.6cqh;
  }
  .opsi {
    position: relative;
    height: 10.5cqh;
    padding-left: 4cqw;
    display: flex;
    align-items: center;
    font-family: var(--font);
    font-size: 5.2cqh;
    font-weight: normal;
    font-synthesis: none;
    color: var(--teks);
    text-shadow: 0.3cqh 0.3cqh 0 rgba(0, 0, 0, 0.3);
    text-align: left;
    background: var(--opsi);
    border: 0.45cqh solid var(--garis);
    border-radius: 1cqh;
    box-shadow: -1.2cqw 1.1cqh 0 var(--bayang);
    cursor: pointer;
    transition: transform 0.15s;
  }
  .opsi:hover, .opsi:focus-visible { transform: translateY(-0.6cqh); }
  .opsi:active { transform: translate(-0.3cqw, 0.4cqh); box-shadow: -0.6cqw 0.5cqh 0 var(--bayang); }
  .opsi:focus-visible { outline: 0.6cqh solid var(--oranye); outline-offset: 0.4cqh; }

  /* Jawaban benar: garis lebih tebal + bintang (tidak hanya bergantung warna) */
  .opsi.benar { border-width: 1cqh; background: #fff; }
  .opsi.benar::after {
    content: '⭐';
    position: absolute;
    right: 2cqw;
    top: 50%;
    transform: translateY(-50%);
    font-size: 7cqh;
    text-shadow: none;
  }
  /* Jawaban salah: bergoyang */
  .opsi.goyang { animation: goyang 0.4s; }
  @keyframes goyang {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-1cqw); }
    75% { transform: translateX(1cqw); }
  }

  /* Pesan kecil di bawah jawaban */
  .pesan {
    position: absolute;
    left: 55cqw;
    top: 79cqh;
    width: 34.5cqw;
    font-size: 5cqh;
    color: var(--navy);
    text-align: center;
  }

  /* Titik kemajuan (soal ke berapa), di atas */
  .progress {
    position: absolute;
    top: 4.5cqh;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 1.2cqw;
  }
  .titik {
    width: 2.6cqh;
    height: 2.6cqh;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.85);
    border: 0.5cqh solid var(--garis);
  }
  .titik.selesai { background: var(--oranye); }
  .titik.sekarang { transform: scale(1.35); }

  /* ===== Tombol ===== */
  .tombol {
    padding: 0.2em 0.8em;
    min-width: 17cqw;
    font-family: var(--font);
    font-size: 4.6cqh;
    font-weight: normal;
    font-synthesis: none;
    line-height: 1.3;
    color: #fff;
    text-shadow: 0 2px 0 rgba(0, 0, 0, 0.25);
    border: none;
    border-radius: 12px;
    box-shadow: 0 5px 0 var(--shadow);
    cursor: pointer;
    transition: transform 0.15s;
  }
  .tombol.pink { background: var(--pink); }
  .tombol.oranye { background: var(--oranye); }
  .tombol:hover { transform: translateY(-3px); }
  .tombol:active { transform: translateY(2px); box-shadow: 0 2px 0 var(--shadow); }
  .tombol:focus-visible { outline: 4px solid var(--navy); outline-offset: 3px; }
  #kembali { position: absolute; left: 4cqw; bottom: 5cqh; }

  /* ===== Layar hasil ===== */
  .hasil {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 2cqh;
    text-align: center;
  }
  .hasil h1 {
    font-family: var(--font);
    font-weight: normal;
    font-synthesis: none;
    font-size: 10cqh;
    color: var(--teks);
    text-shadow: 0.3cqh 0.3cqh 0 rgba(0, 0, 0, 0.25);
  }
  .bintang { font-size: 13cqh; line-height: 1.1; }
  .skor { font-size: 6cqh; color: var(--navy); }
  .baris { display: flex; gap: 3cqw; margin-top: 3cqh; }

  @media (prefers-reduced-motion: reduce) {
    .opsi, .tombol { transition: none; }
    .opsi.goyang { animation: none; }
  }

  /* ===== Layar pilih kuis ===== */
  .layar-pilih {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2cqh;
    padding: 5cqh 5cqw 15cqh;
  }
  .layar-pilih h1 {
    font-family: var(--font);
    font-weight: normal;
    font-synthesis: none;
    font-size: 8cqh;
    color: var(--teks);
    text-shadow: 0.3cqh 0.3cqh 0 rgba(0, 0, 0, 0.25);
  }
  .daftar {
    width: 100%;
    flex: 1;
    overflow-y: auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 3cqh 2.5cqw;
    align-content: start;
    padding: 1cqh 1.5cqw 2cqh;
  }
  .daftar .opsi { height: auto; min-height: 11cqh; padding: 1cqh 1.5cqw; font-size: 4cqh; flex-direction: column; justify-content: center; align-items: flex-start; }
  .daftar .opsi small { font-size: 2.6cqh; opacity: 0.8; }
  .info-kosong { font-size: 4.6cqh; color: var(--navy); text-align: center; }
  .simpan { font-size: 3.4cqh; color: var(--navy); min-height: 4cqh; }
  .btn-kembali { position: absolute; left: 4cqw; bottom: 5cqh; }

  /* ===== Layar pilih nama (versi taman warna-warni + dropdown kelas) ===== */
  #layarNama {
    background: url('gambar/bg-menu.png') center / cover no-repeat;
  }
  .judul-nama {
    position: absolute;
    top: 6cqh;
    left: 0;
    right: 0;
    text-align: center;
    font-family: var(--font);
    font-weight: normal;
    font-synthesis: none;
    font-size: 8cqh;
    color: var(--teks);
  }
  .pilih-kelas {
    position: absolute;
    top: 3cqh;
    right: 4cqw;
    width: 22cqw;
    padding: 0.6cqh 1cqw;
    font-family: var(--font);
    font-size: 3.6cqh;
    color: var(--teks);
    background: #f2f4fb;
    border: 0.4cqh solid #000;
    border-radius: 1cqh;
    cursor: pointer;
  }
  .grid-nama {
    position: absolute;
    left: 6.5cqw;
    right: 6.5cqw;
    top: 22cqh;
    bottom: 14cqh;
    overflow-y: auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 3cqh 3cqw;
    align-content: start;
    padding: 1cqh;
  }
  .kartu-nama {
    min-height: 13cqh;
    padding: 1cqh 1.5cqw;
    font-family: var(--font);
    font-size: 4cqh;
    font-weight: normal;
    font-synthesis: none;
    color: var(--teks);
    text-align: center;
    background: #fff1c6;
    border: 0.45cqh solid #c8905a;
    border-radius: 1cqh;
    cursor: pointer;
    transition: transform 0.15s;
  }
  .kartu-nama:hover, .kartu-nama:focus-visible { transform: translateY(-0.6cqh); }
  .kartu-nama:focus-visible { outline: 0.6cqh solid var(--oranye); outline-offset: 0.4cqh; }
  #kembaliNama { left: auto; right: 4cqw; }   /* di kanan supaya tidak menutupi papan PLAYGROUND */
  @media (prefers-reduced-motion: reduce) { .kartu-nama { transition: none; } }

  /* ===== Layar pilih kuis (versi taman warna-warni) ===== */
  #layarKuis {
    background: url('gambar/bg-menu.png') center / cover no-repeat;
  }
  .judul-kuis {
    position: absolute;
    top: 20cqh;
    left: 4cqw;
    right: 4cqw;
    text-align: center;
    font-family: var(--font);
    font-weight: normal;
    font-synthesis: none;
    font-size: 7cqh;
    line-height: 1.2;
    color: var(--teks);
  }
  .info-kuis {
    position: absolute;
    top: 38cqh;
    left: 0;
    right: 0;
    text-align: center;
    font-size: 4.6cqh;
    color: var(--navy);
  }
  .daftar-kuis {
    position: absolute;
    left: 24cqw;
    right: 24cqw;
    top: 37cqh;
    bottom: 14cqh;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 4.5cqh;
    padding: 1cqh;
  }
  .kartu-kuis {
    flex: none;
    min-height: 17cqh;
    padding: 1.5cqh 2cqw;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 0.8cqh;
    font-family: var(--font);
    font-weight: normal;
    font-synthesis: none;
    color: var(--teks);
    text-align: center;
    background: #fff1c6;
    border: 0.45cqh solid #c8905a;
    border-radius: 1cqh;
    cursor: pointer;
    transition: transform 0.15s;
  }
  .kartu-kuis .judul { font-size: 4.2cqh; }
  .kartu-kuis .ket { font-size: 3.6cqh; color: #333; }
  .kartu-kuis:hover, .kartu-kuis:focus-visible { transform: translateY(-0.6cqh); }
  .kartu-kuis:focus-visible { outline: 0.6cqh solid var(--oranye); outline-offset: 0.4cqh; }
  #kembaliKuis { left: auto; right: 4cqw; }
  @media (prefers-reduced-motion: reduce) { .kartu-kuis { transition: none; } }
</style>
</head>
<body>

<div class="stage">

  <!-- ===== LAYAR PILIH NAMA (murid tidak perlu login) ===== -->
  <main id="layarNama" class="screen active">
    <h1 class="judul-nama">Siapa Namamu?</h1>
    <select id="pilihKelas" class="pilih-kelas" aria-label="Pilih kelas"></select>
    <div class="grid-nama" id="daftarNama"></div>
    <button class="tombol pink btn-kembali" id="kembaliNama">Kembali</button>
  </main>

  <!-- ===== LAYAR PILIH KUIS ===== -->
  <main id="layarKuis" class="screen">
    <h1 class="judul-kuis" id="halo">Pilih kuis</h1>
    <div class="info-kuis" id="infoKuis"></div>
    <div class="daftar-kuis" id="daftarKuis"></div>
    <button class="tombol pink btn-kembali" id="kembaliKuis">Kembali</button>
  </main>

  <!-- ===== LAYAR SOAL ===== -->
  <main id="layarSoal" class="screen">
    <div class="progress" id="progress" aria-hidden="true"></div>
    <p class="tanya" id="tanya"></p>
    <div class="kotak" id="kotak" aria-hidden="true"></div>
    <div class="pilihan" id="pilihan"></div>
    <div class="pesan" id="pesan" aria-live="polite"></div>
    <button class="tombol pink" id="kembali">Kembali</button>
  </main>

  <!-- ===== LAYAR HASIL ===== -->
  <main id="layarHasil" class="screen">
    <div class="hasil">
      <h1>Hebat sekali!</h1>
      <div class="bintang" id="bintang" aria-hidden="true"></div>
      <div class="skor" id="skor"></div>
      <div class="simpan" id="simpanInfo" aria-live="polite"></div>
      <div class="baris">
        <button class="tombol oranye" id="ulang">Main lagi</button>
        <button class="tombol pink" id="menu">Kembali</button>
      </div>
    </div>
  </main>

</div>

<script>
  // ====== DATA DARI DATABASE (dibuat PHP di bagian atas file ini) ======
  // murid : daftar murid (pilih nama, tanpa login)
  // kuis  : jadwal kuis + soalnya. Soal diatur Operator di menu Kuis.
  //   tampilan : isi kotak besar di kiri (emoji / huruf / angka, atau kode warna #ff0000)
  //   pilihan  : {h: huruf asli A/B/C di database, t: teks}; urutan tampil diacak, label A/B/C dibuat otomatis
  var DATA = <?= $JSON ?>;

  var HURUF = ['A', 'B', 'C', 'D'];

  var murid = null;  // murid yang sedang bermain
  var kuis = null;   // kuis yang dikerjakan
  var soal = [];     // soal kuis itu
  var no = 0;        // nomor soal sekarang
  var skor = 0;      // jumlah soal benar di percobaan pertama
  var salah = false; // sudah salah di soal ini?
  var kunci = false; // sudah dijawab benar? (tombol dikunci sebentar)
  var percobaan = 0; // berapa kali menjawab di soal ini
  var catat = {};    // soal_id -> {h: jawaban PERTAMA, p: jumlah percobaan} (dikirim ke guru untuk dikoreksi)

  function $(id) { return document.getElementById(id); }

  function tampilkanLayar(id) {
    document.querySelectorAll('.screen').forEach(function (s) {
      s.classList.toggle('active', s.id === id);
    });
  }

  // Suara: membacakan teks (membantu anak yang belum bisa membaca)
  function bicara(teks) {
    try {
      speechSynthesis.cancel();
      var u = new SpeechSynthesisUtterance(teks);
      u.lang = 'id-ID';
      u.rate = 0.85;
      speechSynthesis.speak(u);
    } catch (e) { /* abaikan kalau tidak didukung */ }
  }

  function acak(daftar) {
    return daftar.slice().sort(function () { return Math.random() - 0.5; });
  }

  function tombolDaftar(teks, kecil, aksi) {
    var b = document.createElement('button');
    b.className = 'opsi';
    var a = document.createElement('span'); a.textContent = teks; b.appendChild(a);
    if (kecil) { var c = document.createElement('small'); c.textContent = kecil; b.appendChild(c); }
    b.addEventListener('click', aksi);
    return b;
  }

  // ===== 1. pilih nama (bisa difilter per kelas lewat dropdown) =====
  function isiDropdownKelas() {
    var sel = $('pilihKelas');
    if (sel.options.length) return;               // sudah diisi, jangan diulang
    var semua = document.createElement('option');
    semua.value = 'Semua';
    semua.textContent = 'Semua Kelas';
    sel.appendChild(semua);
    var sudah = [];
    DATA.murid.forEach(function (m) {
      if (sudah.indexOf(m.kelas) === -1) sudah.push(m.kelas);
    });
    sudah.sort().forEach(function (k) {
      var o = document.createElement('option');
      o.value = k;
      o.textContent = k;
      sel.appendChild(o);
    });
  }

  function tampilDaftarNama() {
    var d = $('daftarNama');
    var kelas = $('pilihKelas').value;
    d.innerHTML = '';
    var daftar = DATA.murid.filter(function (m) {
      return kelas === 'Semua' || m.kelas === kelas;
    });
    if (!daftar.length) {
      var p = document.createElement('div');
      p.className = 'info-kosong';
      p.textContent = DATA.murid.length ? 'Belum ada murid di kelas ini.' : 'Data murid belum diisi. Minta Pak/Bu Guru ya!';
      d.appendChild(p);
    }
    daftar.forEach(function (m) {
      var b = document.createElement('button');
      b.className = 'kartu-nama';
      b.textContent = m.nama;
      b.addEventListener('click', function () { pilihMurid(m); });
      d.appendChild(b);
    });
  }

  function tampilNama() {
    isiDropdownKelas();
    tampilDaftarNama();
    tampilkanLayar('layarNama');
    bicara('Siapa namamu?');
  }

  // ===== 2. pilih kuis (kuis untuk kelas murid itu) =====
  function pilihMurid(m) {
    murid = m;
    var ada = DATA.kuis.filter(function (k) {
      return k.buka && (k.kelas === 'Semua' || k.kelas === m.kelas);
    });
    if (ada.length === 1) { mulaiKuis(ada[0]); return; }
    var depan = m.nama.split(' ')[0];                    // pakai nama depan saja
    $('halo').textContent = 'Halo ' + depan + ', mau mulai dari mana?';
    $('infoKuis').textContent = ada.length ? '' : 'Belum ada kuis untuk kelasmu.';
    var d = $('daftarKuis');
    d.innerHTML = '';
    ada.forEach(function (k) {
      var b = document.createElement('button');
      b.className = 'kartu-kuis';
      var j = document.createElement('span'); j.className = 'judul'; j.textContent = k.judul;
      var t = document.createElement('span'); t.className = 'ket'; t.textContent = k.tanggal + ' • ' + k.soal.length + ' soal';
      b.appendChild(j);
      b.appendChild(t);
      b.addEventListener('click', function () { mulaiKuis(k); });
      d.appendChild(b);
    });
    tampilkanLayar('layarKuis');
    bicara('Halo ' + depan + '. ' + (ada.length ? 'Mau mulai dari mana?' : 'Belum ada kuis'));
  }

  function mulaiKuis(k) {
    kuis = k;
    soal = k.soal;
    mulai();
  }

  // ===== 3. kerjakan soal =====
  function tampilSoal() {
    var s = soal[no];
    salah = false;
    kunci = false;
    percobaan = 0;

    $('tanya').textContent = s.tanya;
    $('pesan').textContent = '';

    // kotak besar di kiri: gambar soal, warna, atau emoji/huruf/angka
    var k = $('kotak');
    var warna = /^#[0-9a-fA-F]{6}$/.test(s.tampilan);
    k.textContent = '';
    k.style.removeProperty('--c');
    if (s.gambar) {
      k.className = 'kotak benda';
      var im = document.createElement('img');
      im.src = s.gambar; im.alt = '';
      im.style.maxWidth = '100%'; im.style.maxHeight = '100%';
      k.appendChild(im);
    } else if (warna) {
      k.className = 'kotak warna';
      k.style.setProperty('--c', s.tampilan);
    } else {
      k.className = 'kotak benda';
      k.textContent = s.tampilan || '❓';
    }

    // titik kemajuan
    $('progress').innerHTML = '';
    soal.forEach(function (x, i) {
      var t = document.createElement('span');
      t.className = 'titik' + (i < no ? ' selesai' : '') + (i === no ? ' sekarang' : '');
      $('progress').appendChild(t);
    });

    // pilihan jawaban: A. B. C. (urutan isi diacak)
    $('pilihan').innerHTML = '';
    acak(s.pilihan).forEach(function (p, i) {
      var b = document.createElement('button');
      b.className = 'opsi';
      b.textContent = HURUF[i] + '. ' + p.t;
      b.addEventListener('click', function () { jawab(b, p); });
      $('pilihan').appendChild(b);
    });

    // bacakan soal; untuk soal warna, tambahkan kalimat tanya
    bicara(warna ? 'Warna apakah ini?' : s.tanya);
  }

  function jawab(tombol, p) {
    if (kunci) return;
    var s = soal[no];
    percobaan++;
    if (!catat[s.id]) catat[s.id] = { h: p.h, p: 1 };   // jawaban pertama itulah yang dinilai
    catat[s.id].p = percobaan;

    if (p.h === s.benar) {
      kunci = true;
      if (!salah) skor++;
      tombol.classList.add('benar');
      $('pesan').textContent = 'Hebat!';
      bicara('Hebat! Ini ' + p.t);
      setTimeout(soalBerikut, 1500);
    } else {
      salah = true;
      tombol.classList.remove('goyang');
      void tombol.offsetWidth;            // supaya animasi bisa diulang
      tombol.classList.add('goyang');
      $('pesan').textContent = 'Coba lagi ya!';
      bicara('Coba lagi ya');
    }
  }

  function soalBerikut() {
    no++;
    if (no < soal.length) {
      tampilSoal();
    } else {
      tampilHasil();
    }
  }

  // ===== 4. hasil + simpan ke database (supaya guru bisa mengoreksi) =====
  function simpanHasil() {
    var info = $('simpanInfo');
    info.textContent = 'Menyimpan nilai...';
    var jawaban = soal.map(function (s) {
      var c = catat[s.id] || { h: '', p: 1 };
      return { soal_id: s.id, huruf: c.h, percobaan: c.p };
    });
    fetch('simpan_kuis.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ csrf: DATA.csrf, murid_id: murid.id, jadwal_id: kuis.id, jawaban: jawaban })
    }).then(function (r) { return r.json(); }).then(function (d) {
      info.textContent = d.ok ? 'Nilaimu sudah tersimpan ✔' : (d.pesan || 'Nilai belum tersimpan.');
    }).catch(function () {
      info.textContent = 'Nilai belum tersimpan. Beri tahu gurumu ya.';
    });
  }

  function tampilHasil() {
    var bintang = '';
    for (var i = 0; i < soal.length; i++) bintang += (i < skor ? '⭐' : '☆');
    $('bintang').textContent = bintang;
    $('skor').textContent = skor + ' dari ' + soal.length + ' benar';
    tampilkanLayar('layarHasil');
    bicara('Hebat sekali! ' + skor + ' dari ' + soal.length + ' benar');
    simpanHasil();
  }

  function mulai() {
    no = 0;
    skor = 0;
    catat = {};
    $('simpanInfo').textContent = '';
    tampilkanLayar('layarSoal');
    tampilSoal();
  }

  function keMenu() {
    try { speechSynthesis.cancel(); } catch (e) { /* abaikan */ }
    window.location.href = 'menu.php';
  }

  // Tombol-tombol: Kembali -> menu (Pilih Kategori)
  $('kembali').addEventListener('click', keMenu);
  $('menu').addEventListener('click', keMenu);
  $('kembaliNama').addEventListener('click', keMenu);
  $('kembaliKuis').addEventListener('click', tampilNama);
  $('ulang').addEventListener('click', mulai);
  $('pilihKelas').addEventListener('change', tampilDaftarNama);

  tampilNama();
</script>
</body>
</html>