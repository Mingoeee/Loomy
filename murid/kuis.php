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
</style>
</head>
<body>

<div class="stage">

  <!-- ===== LAYAR SOAL ===== -->
  <main id="layarSoal" class="screen active">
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
      <div class="baris">
        <button class="tombol oranye" id="ulang">Main lagi</button>
        <button class="tombol pink" id="menu">Kembali</button>
      </div>
    </div>
  </main>

</div>

<script>
  // ====== ISI SOAL (ubah di sini kalau mau tambah / ganti soal) ======
  // tanya   : kalimat soal
  // warna   : kode warna untuk kotak besar di kiri  (untuk soal warna)
  // benda   : tulisan / emoji di kotak besar kiri   (untuk soal angka, huruf, dll)
  // benar   : jawaban yang benar (harus sama dengan salah satu pilihan)
  // pilihan : daftar jawaban (urutannya diacak, huruf A/B/C dibuat otomatis)
  var soal = [
    { tanya: 'Mari kita lihat! Warna apakah ini?', warna: '#ff5252',
      benar: 'Merah',  pilihan: ['Merah', 'Hijau', 'Kuning'] },

    { tanya: 'Mari kita lihat! Warna apakah ini?', warna: '#3b82f6',
      benar: 'Biru',   pilihan: ['Biru', 'Kuning', 'Merah'] },

    { tanya: 'Mari kita lihat! Warna apakah ini?', warna: '#ffd93b',
      benar: 'Kuning', pilihan: ['Biru', 'Kuning', 'Merah'] },

    { tanya: 'Mari kita hitung! Ada berapa apel?', benda: '🍎🍎🍎',
      benar: '3',      pilihan: ['2', '3', '4'] },

    { tanya: 'Mari kita lihat! Huruf apakah ini?', benda: 'A',
      benar: 'A',      pilihan: ['B', 'A', 'D'] }
  ];

  var HURUF = ['A', 'B', 'C', 'D'];

  var no = 0;        // nomor soal sekarang
  var skor = 0;      // jumlah soal benar di percobaan pertama
  var salah = false; // sudah salah di soal ini?
  var kunci = false; // sudah dijawab benar? (tombol dikunci sebentar)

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

  function tampilSoal() {
    var s = soal[no];
    salah = false;
    kunci = false;

    $('tanya').textContent = s.tanya;
    $('pesan').textContent = '';

    // kotak besar di kiri
    var k = $('kotak');
    if (s.warna) {
      k.className = 'kotak warna';
      k.style.setProperty('--c', s.warna);
      k.textContent = '';
    } else {
      k.className = 'kotak benda';
      k.textContent = s.benda;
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
    acak(s.pilihan).forEach(function (isi, i) {
      var b = document.createElement('button');
      b.className = 'opsi';
      b.textContent = HURUF[i] + '. ' + isi;
      b.addEventListener('click', function () { jawab(b, isi); });
      $('pilihan').appendChild(b);
    });

    // bacakan soal; untuk soal warna, tambahkan kalimat tanya
    bicara(s.warna ? 'Warna apakah ini?' : s.tanya);
  }

  function jawab(tombol, isi) {
    if (kunci) return;

    if (isi === soal[no].benar) {
      kunci = true;
      if (!salah) skor++;
      tombol.classList.add('benar');
      $('pesan').textContent = 'Hebat!';
      bicara('Hebat! Ini ' + isi);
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

  function tampilHasil() {
    var bintang = '';
    for (var i = 0; i < soal.length; i++) bintang += (i < skor ? '⭐' : '☆');
    $('bintang').textContent = bintang;
    $('skor').textContent = skor + ' dari ' + soal.length + ' benar';
    tampilkanLayar('layarHasil');
    bicara('Hebat sekali! ' + skor + ' dari ' + soal.length + ' benar');
  }

  function mulai() {
    no = 0;
    skor = 0;
    tampilkanLayar('layarSoal');
    tampilSoal();
  }

  // Tombol-tombol: Kembali -> menu (Pilih Kategori)
  $('kembali').addEventListener('click', function () {
    try { speechSynthesis.cancel(); } catch (e) { /* abaikan */ }
    window.location.href = 'menu.php';
  });
  $('menu').addEventListener('click', function () {
    try { speechSynthesis.cancel(); } catch (e) { /* abaikan */ }
    window.location.href = 'menu.php';
  });
  $('ulang').addEventListener('click', mulai);

  mulai();
</script>
</body>
</html>