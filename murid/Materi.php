<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LOOMY - Materi</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&display=swap" rel="stylesheet">
<style>

  /* ===== Font Marykate =====
     Taruh file fontnya di folder "fonts" (sejajar dengan file html ini).
     Browser mencoba url di bawah satu per satu sampai ada yang ketemu.
     Pastikan salah satu nama file di bawah SAMA PERSIS dengan file kamu
     (huruf besar-kecil dan ekstensinya). */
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
    --brown: #6b3a1e;
    --orange: #f07f2a;
    --orange-dark: #b85a14;
    --card: #f5f6fc;
    --shadow: #2b2b2b;

    /* Samakan dengan index.html:
       warna sisi gelap di kiri-kanan, dan jarak panggung ke tepi jendela */
    --page-bg: #0f1115;
    --pad: 20px;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }

  /* Halaman gelap, panggung (stage) ada di tengah.
     Sama seperti tampilan index: gambar tidak melar dan tidak terpotong. */
  body {
    display: grid;
    place-items: center;
    overflow: hidden;
    background: var(--page-bg);
    font-family: 'Fredoka', 'Comic Sans MS', sans-serif;
  }

  /* Panggung dengan rasio 16:10 (sama seperti gambar background).
     Ukurannya menyesuaikan jendela, selalu utuh. */
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 16 / 10;
    container-type: size;          /* supaya ukuran isi bisa pakai cqw / cqh */
    overflow: hidden;
    /* Simpan gambar di gambar/bg-menu.png (atau ganti nama file di sini).
       Kalau gambar belum ada, otomatis pakai warna lembut. */
    background:
      url('gambar/bg-menu.png') center / 100% 100% no-repeat,
      linear-gradient(#fff3d6, #ffd9a0);
  }

  /* ===== Layar ===== */
  .screen {
    position: absolute;
    inset: 0;
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;   /* judul + kartu + tombol di tengah panggung */
    padding-bottom: 4cqh;      /* naikkan sedikit; makin besar angkanya, makin ke atas */
  }
  .screen.active { display: flex; }

  h1 {
    font-size: 10cqh;
    color: var(--navy);
    text-shadow: 0 3px 0 rgba(255, 255, 255, 0.7);
    text-align: center;
  }

  .cards {
    display: flex;
    justify-content: center;
    gap: 3cqw;
    width: 82cqw;
    margin-top: 4cqh;
  }

  /* Susunan 2 kartu besar, dipakai di layar Materi Huruf */
  .cards.dua { width: 60cqw; gap: 6cqw; }

/* tulisan di dalam dua kotak dikecilkan */
.cards.dua .label { font-size: 4.4cqh; }

  .card {
    flex: 1;
    height: 36cqh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1cqh;
    font-family: inherit;
    background: var(--card);
    border: none;
    border-radius: 14px;
    box-shadow: 0 5px 0 var(--shadow);
    cursor: pointer;
    transition: transform 0.15s;
  }
  .card:hover,
  .card:focus-visible { transform: translateY(-6px) rotate(-1deg); }
  .card:active { transform: translateY(2px); box-shadow: 0 2px 0 var(--shadow); }
  .card:focus-visible { outline: 4px solid var(--orange); outline-offset: 3px; }

  .icon { font-size: 16cqh; line-height: 1; }
  .icon img { height: 21cqh; display: block; }
  .label {
    font-family: 'Marykate', 'Fredoka', sans-serif;
    font-size: 6.4cqh;
    font-weight: normal;
    font-synthesis: none;
    color: var(--brown);
  }

  /* ===== Tombol Kembali (pink, kotak membulat, bayangan seperti kartu) ===== */
  .kembali {
    --pink: #e8507f;
    margin-top: 5cqh;
    min-width: 22cqw;
    padding: 0.2em 0.8em;
    font-family: 'Marykate', 'Fredoka', sans-serif;
    font-size: 5.5cqh;
    font-weight: normal;       /* Marykate hanya punya 1 ketebalan */
    font-synthesis: none;      /* jangan menebalkan font secara palsu */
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
    .card, .kembali { transition: none; }
  }
</style>
</head>
<body>

<div class="stage">

  <!-- ===== LAYAR 1: Pilihan Materi ===== -->
  <main id="materi" class="screen active">
    <h1>Mau belajar apa?</h1>

    <div class="cards">
      <button class="card" data-go="huruf">
        <span class="icon" aria-hidden="true"><img src="gambar/huruf.png" alt="" onerror="this.replaceWith('🔤')"></span>
        <span class="label">Huruf</span>
      </button>

      <button class="card" data-go="angka">
        <span class="icon" aria-hidden="true"><img src="gambar/angka.png" alt="" onerror="this.replaceWith('🔢')"></span>
        <span class="label">Angka</span>
      </button>

      <button class="card" data-go="BelajarWarna.php">
        <span class="icon" aria-hidden="true"><img src="gambar/warna.png" alt="" onerror="this.replaceWith('🎨')"></span>
        <span class="label">Warna</span>
      </button>
    </div>

    <!-- Kembali ke menu (Pilih Kategori) -->
    <button class="kembali" id="kembali-menu">Kembali</button>
  </main>

  <!-- ===== LAYAR 2: Materi Huruf ===== -->
  <main id="huruf" class="screen">
    <h1>Materi Huruf</h1>

    <div class="cards dua">
      <!-- Mengenal Huruf -> membuka BelajarHuruf.php (kartu alfabet A-Z) -->
      <button class="card" data-go="BelajarHuruf.php">
        <span class="icon" aria-hidden="true"><img src="gambar/mengenalhuruf.png" alt="" onerror="this.replaceWith('🔤')"></span>
        <span class="label">Mengenal Huruf</span>
      </button>

      <button class="card" data-go="BelajarMenulisHuruf.php">
        <span class="icon" aria-hidden="true"><img src="gambar/menulisangka.png" alt="" onerror="this.replaceWith('✏️')"></span>
        <span class="label">Menulis Huruf</span>
      </button>
    </div>

    <!-- Kembali ke sub-menu Materi -->
    <button class="kembali" id="kembali-huruf">Kembali</button>
  </main>

  <!-- ===== LAYAR 3: Materi Angka ===== -->
  <main id="angka" class="screen">
    <h1>Materi Angka</h1>

    <div class="cards dua">
      <!-- Mengenal Angka -> membuka BelajarAngka.php (kartu angka 1-30) -->
      <button class="card" data-go="BelajarAngka.php">
        <span class="icon" aria-hidden="true"><img src="gambar/mengenalangka.png" alt="" onerror="this.replaceWith('🔢')"></span>
        <span class="label">Mengenal Angka</span>
      </button>

      <!-- Menulis Angka -> membuka BelajarMenulisAngka.php (menulis angka 0-30) -->
      <button class="card" data-go="BelajarMenulisAngka.php">
        <span class="icon" aria-hidden="true"><img src="gambar/menulisangka.png" alt="" onerror="this.replaceWith('✏️')"></span>
        <span class="label">Menulis Angka</span>
      </button>
    </div>

    <!-- Kembali ke sub-menu Materi -->
    <button class="kembali" id="kembali-angka">Kembali</button>
  </main>

</div>

<script>
  // Pindah antar layar (pilihan materi <-> Materi Huruf)
  function tampilkan(id) {
    document.querySelectorAll('.screen').forEach(function (s) {
      s.classList.toggle('active', s.id === id);
    });
  }

  // Suara pendek: menyebut nama kartu (membantu anak yang belum bisa membaca)
  function bicara(teks) {
    try {
      speechSynthesis.cancel();
      var u = new SpeechSynthesisUtterance(teks);
      u.lang = 'id-ID';
      u.rate = 0.85;
      speechSynthesis.speak(u);
    } catch (e) { /* kalau browser tidak mendukung, abaikan */ }
  }

  // Semua kartu
  document.querySelectorAll('.card').forEach(function (kartu) {
    kartu.addEventListener('click', function () {
      var nama = kartu.querySelector('.label').textContent;
      var tujuan = kartu.dataset.go;
      bicara(nama);

      if (tujuan === 'huruf' || tujuan === 'angka') {
        tampilkan(tujuan);             // layar Materi Huruf / Materi Angka (masih di halaman ini)
      } else {
        // tunggu sebentar supaya suaranya sempat terdengar
        setTimeout(function () { window.location.href = tujuan; }, 600);
      }
    });
  });

  // Kembali dari pilihan materi -> menu (Pilih Kategori)
  document.getElementById('kembali-menu').addEventListener('click', function () {
    window.location.href = 'menu.php';
  });
  // Kembali dari Materi Huruf -> pilihan materi
  document.getElementById('kembali-huruf').addEventListener('click', function () {
    tampilkan('materi');
  });

  // Kembali dari Materi Angka -> pilihan materi
  document.getElementById('kembali-angka').addEventListener('click', function () {
    tampilkan('materi');
  });

  // materi.php#huruf / materi.php#angka -> langsung buka layar Materi Huruf / Materi Angka
  // (dipakai tombol kembali di halaman Belajar Huruf, Menulis Huruf, Angka, dan Menulis Angka)
  if (location.hash === '#huruf') tampilkan('huruf');
  if (location.hash === '#angka') tampilkan('angka');
</script>
</body>
</html>