<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LOOMY - Jadwal Hari Ini</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&display=swap" rel="stylesheet">
<style>

  /* ===== Font Marykate (untuk tombol Kembali) ===== */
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
    --navy: #1b2a41;
    --card: #f5f6fc;
    --shadow: #2b2b2b;
    --pink: #e8507f;
    --tab: #fff3c4;

    --page-bg: #0f1115;
    --pad: 20px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }

  body {
    display: grid;
    place-items: center;
    overflow: hidden;
    background: var(--page-bg);
    font-family: 'Fredoka', 'Comic Sans MS', sans-serif;
  }

  /* Panggung 16:10, sama seperti halaman menu */
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 16 / 10;
    container-type: size;
    overflow: hidden;
    background:
      url('gambar/bg-menu.png') center / 100% 100% no-repeat,
      linear-gradient(#fff3d6, #ffd9a0);
  }

  .screen {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding-bottom: 4cqh;
  }

  h1 {
    font-size: 7.6cqh;
    font-weight: 700;
    color: var(--navy);
    text-shadow: 0 3px 0 rgba(255, 255, 255, 0.7);
    text-align: center;
  }

  /* ===== Tab hari (Senin - Jumat) ===== */
  .hari {
    display: flex;
    justify-content: center;
    gap: 1.9cqw;
    margin-top: 4cqh;
  }

  .hari button {
    width: 11cqw;
    padding: 0.55em 0;
    font-family: inherit;
    font-size: 4.2cqh;
    font-weight: 700;
    color: var(--navy);
    background: var(--tab);
    border: 0.4cqh solid var(--pink);
    border-radius: 1.8cqh;
    box-shadow: 0 0.8cqh 0 var(--shadow);
    cursor: pointer;
    transition: transform 0.15s, background 0.15s;
  }
  .hari button:hover { transform: translateY(-3px); }
  .hari button:active { transform: translateY(2px); box-shadow: 0 0.3cqh 0 var(--shadow); }
  .hari button:focus-visible { outline: 4px solid var(--navy); outline-offset: 3px; }
  /* hari yang sedang dipilih (kalau tidak mau ada tandanya, hapus baris di bawah) */
  .hari button.aktif { background: #ffd966; }

  /* ===== Kartu kegiatan ===== */
  .kegiatan {
    display: flex;
    justify-content: center;
    gap: 3.5cqw;
    width: 86cqw;
    margin-top: 6cqh;
  }

  .item {
    flex: 1;
    height: 30cqh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    padding: 2cqh 0 2.6cqh;
    background: var(--card);
    border-radius: 1.6cqh;
    box-shadow: 0 5px 0 var(--shadow);
    cursor: pointer;
    transition: transform 0.15s;
  }
  .item:hover { transform: translateY(-4px) rotate(-0.6deg); }
  .item:active { transform: translateY(2px); box-shadow: 0 2px 0 var(--shadow); }

  .jam, .nama {
    font-size: 3.2cqh;
    font-weight: 700;
    color: #111;
    line-height: 1.1;
  }

  .icon { font-size: 12cqh; line-height: 1; }
  .icon img { height: 16cqh; display: block; }

  /* ===== Tombol Kembali ===== */
  .kembali {
    margin-top: 8cqh;
    min-width: 22cqw;
    padding: 0.2em 0.8em;
    font-family: 'Marykate', 'Fredoka', sans-serif;
    font-size: 5.5cqh;
    font-weight: normal;
    font-synthesis: none;
    line-height: 1.3;
    color: #fff;
    text-shadow: 0 2px 0 rgba(0, 0, 0, 0.25);
    background: var(--pink);
    border: none;
    border-radius: 12px;
    box-shadow: 0 5px 0 var(--shadow);
    cursor: pointer;
    transition: transform 0.15s;
  }
  .kembali:hover { transform: translateY(-3px); }
  .kembali:active { transform: translateY(2px); box-shadow: 0 2px 0 var(--shadow); }
  .kembali:focus-visible { outline: 4px solid var(--navy); outline-offset: 3px; }

  @media (prefers-reduced-motion: reduce) {
    .hari button, .item, .kembali { transition: none; }
  }
</style>
</head>
<body>

<div class="stage">
  <main class="screen">
    <h1>Jadwal Hari Ini</h1>

    <!-- tab hari: diisi otomatis oleh script di bawah -->
    <div class="hari" id="hari"></div>

    <!-- kartu kegiatan: diisi otomatis sesuai hari yang dipilih -->
    <div class="kegiatan" id="kegiatan"></div>

    <button class="kembali" id="kembali">Kembali</button>
  </main>
</div>

<script>
  /* ================= DATA JADWAL =================
     Mau ganti jam, nama kegiatan, atau gambar? Cukup ubah di sini.
     Taruh gambarnya di folder "gambar/" dengan nama file yang sama persis.
     "emoji" = tampilan cadangan kalau gambarnya belum ada. */
  var kegiatanHarian = [
    { jam: '08.00', nama: 'berdoa',  gambar: 'gambar/doa.png',  emoji: '🙏' },
    { jam: '08.15', nama: 'belajar', gambar: 'gambar/lampu.png', emoji: '💡' },
    { jam: '09.15', nama: 'kuis',    gambar: 'gambar/kuis.png',    emoji: '❓' },
    { jam: '10.00', nama: 'pulang',  gambar: 'gambar/rumah.png',  emoji: '🏠' }
  ];

  /* Jadwal tiap hari. Sekarang semua hari sama; kalau ada hari yang beda,
     ganti isi hari itu dengan daftar kegiatan lain. */
  var jadwal = {
    'Senin':  kegiatanHarian,
    'Selasa': kegiatanHarian,
    'Rabu':   kegiatanHarian,
    'Kamis':  kegiatanHarian,
    'Jumat':  kegiatanHarian
  };

  var daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

  /* ================= SUARA ================= */
  function bicara(teks) {
    try {
      speechSynthesis.cancel();
      var u = new SpeechSynthesisUtterance(teks);
      u.lang = 'id-ID';
      u.rate = 0.85;
      speechSynthesis.speak(u);
    } catch (e) { /* kalau browser tidak mendukung, abaikan */ }
  }

  /* ================= TAMPILKAN KEGIATAN ================= */
  var boxHari = document.getElementById('hari');
  var boxKegiatan = document.getElementById('kegiatan');

  function tampilkanHari(hari) {
    // tandai tab yang dipilih
    boxHari.querySelectorAll('button').forEach(function (b) {
      b.classList.toggle('aktif', b.textContent === hari);
    });

    // isi ulang kartu kegiatan
    boxKegiatan.innerHTML = '';
    jadwal[hari].forEach(function (k) {
      var kartu = document.createElement('div');
      kartu.className = 'item';

      var jam = document.createElement('span');
      jam.className = 'jam';
      jam.textContent = k.jam;

      var icon = document.createElement('span');
      icon.className = 'icon';
      icon.setAttribute('aria-hidden', 'true');
      var img = document.createElement('img');
      img.src = k.gambar;
      img.alt = '';
      img.onerror = function () { icon.textContent = k.emoji; };
      icon.appendChild(img);

      var nama = document.createElement('span');
      nama.className = 'nama';
      nama.textContent = k.nama;

      kartu.appendChild(jam);
      kartu.appendChild(icon);
      kartu.appendChild(nama);
      kartu.addEventListener('click', function () { bicara(k.nama); });
      boxKegiatan.appendChild(kartu);
    });
  }

  // buat tombol hari
  daftarHari.forEach(function (hari) {
    var tombol = document.createElement('button');
    tombol.textContent = hari;
    tombol.addEventListener('click', function () {
      bicara(hari);
      tampilkanHari(hari);
    });
    boxHari.appendChild(tombol);
  });

  // buka otomatis di hari ini (Senin-Jumat); kalau akhir pekan, tampilkan Senin
  var hariIni = new Date().getDay();            // 0 = Minggu ... 6 = Sabtu
  tampilkanHari(hariIni >= 1 && hariIni <= 5 ? daftarHari[hariIni - 1] : 'Senin');

  // Tombol Kembali -> ke menu utama
  document.getElementById('kembali').addEventListener('click', function () {
    window.location.href = 'menu.php';
  });
</script>
</body>
</html>