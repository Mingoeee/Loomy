<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LOOMY - Jadwal</title>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&display=swap" rel="stylesheet">
<style>
  @font-face {
    font-family: 'Marykate';
    src: url('fonts/marykate.ttf') format('truetype'),
         url('fonts/marykate.otf') format('opentype');
    font-display: swap;
  }
  :root { --navy:#1b2a41; --card:#f5f6fc; --shadow:#2b2b2b; --pink:#e8507f; --tab:#fff3c4; }
  * { box-sizing:border-box; margin:0; padding:0; }
  html, body { height:100%; }
  body { display:grid; place-items:center; overflow:hidden; background:#0f1115;
         font-family:'Fredoka','Comic Sans MS',sans-serif; }

  .stage { position:relative; width:min(calc(100vw - 40px), calc((100vh - 40px) * 1.6));
    aspect-ratio:16/10; container-type:size; overflow:hidden;
    background:url('gambar/backgroundloomy.png') center/100% 100% no-repeat, linear-gradient(#e3f2f7,#cfe8b4); }
  .screen { position:absolute; inset:0; display:flex; flex-direction:column;
    align-items:center; justify-content:center; padding-bottom:4cqh; }
  h1 { font-size:7.6cqh; color:var(--navy); text-shadow:0 3px 0 rgba(255,255,255,.7); }

  .hari { display:flex; gap:1.9cqw; margin-top:4cqh; }
  .hari button { width:11cqw; padding:.55em 0; font-family:inherit; font-size:4.2cqh; font-weight:700;
    color:var(--navy); background:var(--tab); border:.4cqh solid var(--pink); border-radius:1.8cqh;
    box-shadow:0 .8cqh 0 var(--shadow); cursor:pointer; transition:transform .15s; }
  .hari button:hover { transform:translateY(-3px); }
  .hari button.aktif { background:#ffd966; }

  .kegiatan { display:flex; gap:3.5cqw; width:86cqw; margin-top:6cqh; }
  .item { flex:1; height:30cqh; display:flex; flex-direction:column; align-items:center;
    justify-content:space-between; padding:2cqh 0 2.6cqh; background:var(--card);
    border-radius:1.6cqh; box-shadow:0 5px 0 var(--shadow); cursor:pointer; transition:transform .15s; }
  .item:hover { transform:translateY(-4px) rotate(-.6deg); }
  .jam, .nama { font-size:3.2cqh; font-weight:700; color:#111; line-height:1.1; text-align:center; }
  .icon { font-size:12cqh; line-height:1; }
  .icon img { height:16cqh; display:block; }

  .kembali { margin-top:8cqh; min-width:22cqw; padding:.2em .8em;
    font-family:'Marykate','Fredoka',sans-serif; font-size:5.5cqh; color:#fff; background:var(--pink);
    border:none; border-radius:12px; box-shadow:0 5px 0 var(--shadow); cursor:pointer; }
  button:focus-visible { outline:4px solid var(--navy); outline-offset:3px; }
  @media (prefers-reduced-motion:reduce) { .hari button, .item { transition:none; } }
</style>
</head>
<body>

<div class="stage">
  <main class="screen">
    <h1 id="judul">Jadwal</h1>
    <div class="hari" id="hari"></div>
    <div class="kegiatan" id="kegiatan"></div>
    <button class="kembali" id="kembali">Kembali</button>
  </main>
</div>

<script>
  /* Daftar kegiatan: [nama, gambar, emoji cadangan] */
  var K = {
    doa: ['berdoa', 'gambar/berdoa.png', '🙏'],
    istirahat: ['istirahat', 'gambar/istirahat.png', '🍱'],
    kuis: ['kuis', 'gambar/kuiss.png', '❓'],
    pulang: ['pulang', 'gambar/pulang.png', '🏠'],
    mewarnai: ['mewarnai', 'gambar/warnain.png', '🖍️'],
    menyanyi: ['menyanyi', 'gambar/nyanyi.png', '🎵'],
    olahraga: ['olahraga', 'gambar/olahraga.png', '⚽'],
    bercerita: ['bercerita', 'gambar/cerita.png', '📖'],
    berhitung: ['berhitung', 'gambar/hitung.png', '🔢'],
    membaca: ['membaca', 'gambar/baca.png', '🔤'],
    menggambar: ['menggambar', 'gambar/gambar.png', '🎨'],
    balok: ['main balok', 'gambar/balok.png', '🧱']
  };

  /* Ubah jadwal di sini. Urutan: kegiatan ke-1 sampai ke-4 */
  var jadwal = {
    A: {
      Senin:  ['doa', 'menyanyi',  'mewarnai',  'pulang'],
      Selasa: ['doa', 'bercerita', 'balok',     'pulang'],
      Rabu:   ['doa', 'olahraga',  'menyanyi',  'pulang'],
      Kamis:  ['doa', 'istirahat',   'menggambar','pulang'],
      Jumat:  ['doa', 'mewarnai',  'kuis',      'pulang']
    },
    B: {
      Senin:  ['doa', 'membaca',   'berhitung', 'pulang'],
      Selasa: ['doa', 'istirahat',   'menggambar','pulang'],
      Rabu:   ['doa', 'olahraga',  'membaca',   'pulang'],
      Kamis:  ['doa', 'berhitung', 'kuis',      'pulang'],
      Jumat:  ['doa', 'bercerita', 'balok',     'pulang']
    }
  };

  /* Jam tiap hari, urutannya sama dengan kegiatan. Pulang selalu 10.00 */
  var JAM = {
    A: {
      Senin:  ['07.30', '08.00', '09.00', '10.00'],
      Selasa: ['08.00', '08.20', '09.10', '10.00'],
      Rabu:   ['07.45', '08.00', '09.00', '10.00'],
      Kamis:  ['08.00', '08.45', '09.15', '10.00'],
      Jumat:  ['07.30', '07.50', '08.45', '10.00']
    },
    B: {
      Senin:  ['07.30', '07.45', '08.45', '10.00'],
      Selasa: ['08.00', '08.50', '09.10', '10.00'],
      Rabu:   ['07.30', '07.50', '08.50', '10.00'],
      Kamis:  ['07.45', '08.00', '09.00', '10.00'],
      Jumat:  ['08.00', '08.15', '09.05', '10.00']
    }
  };

  var kelas = new URLSearchParams(location.search).get('kelas') === 'B' ? 'B' : 'A';
  var daftarHari = Object.keys(jadwal[kelas]);
  var boxHari = document.getElementById('hari');
  var boxKegiatan = document.getElementById('kegiatan');
  document.getElementById('judul').textContent = 'Jadwal TK ' + kelas;

  function bicara(teks) {
    if (!window.speechSynthesis) return;
    speechSynthesis.cancel();
    var u = new SpeechSynthesisUtterance(teks);
    u.lang = 'id-ID';
    u.rate = 0.85;
    speechSynthesis.speak(u);
  }

  function tampilkanHari(hari) {
    boxHari.querySelectorAll('button').forEach(function (b) {
      b.classList.toggle('aktif', b.textContent === hari);
    });
    boxKegiatan.innerHTML = '';
    jadwal[kelas][hari].forEach(function (kode, i) {
      var k = K[kode];
      var kartu = document.createElement('div');
      kartu.className = 'item';
      kartu.innerHTML = '<span class="jam">' + JAM[kelas][hari][i] + '</span>' +
        '<span class="icon">' + (k[1] ? '<img src="' + k[1] + '" alt="">' : k[2]) + '</span>' +
        '<span class="nama">' + k[0] + '</span>';
      var img = kartu.querySelector('img');
      if (img) img.onerror = function () { img.parentNode.textContent = k[2]; };
      kartu.onclick = function () { bicara(k[0]); };
      boxKegiatan.appendChild(kartu);
    });
  }

  daftarHari.forEach(function (hari) {
    var tombol = document.createElement('button');
    tombol.textContent = hari;
    tombol.onclick = function () { bicara(hari); tampilkanHari(hari); };
    boxHari.appendChild(tombol);
  });

  var hariIni = new Date().getDay();
  tampilkanHari(hariIni >= 1 && hariIni <= 5 ? daftarHari[hariIni - 1] : 'Senin');

  document.getElementById('kembali').onclick = function () {
    location.href = 'pilih-kelas.php';
  };
</script>
</body>
</html>