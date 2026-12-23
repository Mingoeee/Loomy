<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LOOMY - Pilih Kelas</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;700&family=Poppins:wght@700&display=swap" rel="stylesheet">
<style>
  @font-face {
    font-family: 'Marykate';
    src: url('fonts/marykate.ttf') format('truetype'),
         url('fonts/marykate.otf') format('opentype');
    font-display: swap;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }

  body {
    display: grid;
    place-items: center;
    overflow: hidden;
    background: #0f1115;
  }

  /* Panggung 16:10, sama seperti halaman jadwal */
  .stage {
    position: relative;
    width: min(calc(100vw - 40px), calc((100vh - 40px) * 1.6));
    aspect-ratio: 16 / 10;
    container-type: size;
    overflow: hidden;
    background:
      url('gambar/backgroundloomy.png') center / 100% 100% no-repeat,
      linear-gradient(#e3f2f7, #cfe8b4);
  }

  h1 {
    position: absolute;
    top: 14cqh;
    width: 100%;
    text-align: center;
    font-family: 'Fredoka', 'Comic Sans MS', sans-serif;
    font-size: 9.5cqh;
    color: #1f3a8a;
    text-shadow: 0.3cqh 0.5cqh 0 rgba(20, 35, 80, 0.25);
  }

  .pilihan {
    position: absolute;
    top: 31cqh;
    left: 50%;
    transform: translateX(-50%);
    width: 52cqw;
    display: flex;
    flex-direction: column;
    gap: 6cqh;
  }

  .pilihan button {
    height: 17.5cqh;
    font-family: 'Poppins', sans-serif;
    font-size: 3.8cqh;
    font-weight: 700;
    color: #000;
    background: #fff3c4;
    border: 0.5cqh solid #c48f5c;
    border-radius: 1.6cqh;
    box-shadow: 0 1cqh 3cqh rgba(80, 60, 20, 0.18);
    cursor: pointer;
    transition: transform 0.15s, background 0.15s;
  }
  .pilihan button:hover { transform: translateY(-4px); background: #ffeaa0; }
  .pilihan button:active { transform: translateY(2px); }
  .pilihan button:focus-visible { outline: 4px solid #1f3a8a; outline-offset: 3px; }

  .kembali {
    position: absolute;
    top: 79cqh;
    left: 50%;
    transform: translateX(-50%);
    min-width: 22cqw;
    padding: .2em .8em;
    font-family: 'Marykate', 'Fredoka', sans-serif;
    font-size: 5.5cqh;
    font-weight: 400;
    font-synthesis: none;
    color: #fff;
    background: #e8507f;
    border: none;
    border-radius: 12px;
    box-shadow: 0 5px 0 #2b2b2b;
    cursor: pointer;
  }
  .kembali:hover { transform: translateX(-50%) translateY(-3px); }
  .kembali:focus-visible { outline: 4px solid #1b2a41; outline-offset: 3px; }

  @media (prefers-reduced-motion: reduce) {
    .pilihan button { transition: none; }
  }
</style>
</head>
<body>

<div class="stage">
  <h1>Yuk, Pilih Kelasmu!</h1>

  <div class="pilihan">
    <button type="button" data-kelas="A">JADWAL TK A</button>
    <button type="button" data-kelas="B">JADWAL TK B</button>
  </div>

  <button type="button" class="kembali" id="kembali">Kembali</button>
</div>

<script>
  // Tombol Kembali -> ke menu utama
  document.getElementById('kembali').addEventListener('click', function () {
    window.location.href = 'menu.php';
  });

  // Ganti kalau nama file halaman jadwalmu berbeda
  var HALAMAN_JADWAL = 'jadwal.php';

  document.querySelectorAll('.pilihan button').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
      // kirim pilihan kelas ke halaman jadwal, contoh: jadwal.php?kelas=A
      window.location.href = HALAMAN_JADWAL + '?kelas=' + tombol.dataset.kelas;
    });
  });
</script>
</body>
</html>