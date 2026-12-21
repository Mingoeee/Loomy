<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Belajar Angka 1-30</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }
  body {
    background: var(--page-bg);   /* sisi gelap di kiri-kanan-atas-bawah, sama seperti materi.php */
    display: flex; align-items: center; justify-content: center;
    font-family: 'Fredoka', 'Arial Rounded MT Bold', sans-serif;
    overflow: hidden;
  }

  /* Ukuran panggung disamakan dengan materi.php (menyesuaikan lebar DAN tinggi jendela) */
  :root { --pad: 20px; --page-bg: #0f1115; --stage-bg: #eafdf3; }
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 16 / 10;
    display: flex; align-items: center; justify-content: space-between;
    background: var(--stage-bg);   /* kotak hijau muda = area belajar */
    overflow: hidden;
  }

  /* Tombol bulat hijau (suara & kembali) */
  .round-btn {
    position: absolute; top: 5%;
    width: 8.7%; aspect-ratio: 1;
    border: none; border-radius: 50%;
    background: #22c55e;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: transform .12s;
  }
  .round-btn:active { transform: scale(.92); }
  .round-btn svg { width: 56%; height: 56%; }
  #btnSound { left: 6.8%; }
  #btnBack  { right: 6.8%; }

  /* Panah kuning */
  .arrow-btn {
    background: none; border: none; cursor: pointer;
    width: 11%; transition: transform .12s; flex: none;
  }
  .arrow-btn:active { transform: scale(.9); }
  .arrow-btn svg { width: 100%; height: auto; display: block; }

  /* Kartu */
  .card {
    position: relative;
    width: 67.6%;
    aspect-ratio: 730 / 490;
    margin-top: 3%;
    container-type: size;
  }
  .card > svg.bg { position: absolute; inset: 0; width: 100%; height: 100%; }

  .content {
    position: absolute;
    left: 4.5%; right: 4.5%; top: 6.7%; bottom: 6.7%;
    display: grid; grid-template-columns: 1fr 1fr;
  }

  /* Halaman kiri: angka + tulisan */
  .page-left {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 1.5cqw; overflow: hidden; white-space: nowrap;
  }
  .num {
    font-weight: 700; font-size: 27cqw; line-height: .9;
    color: #f97316; letter-spacing: -.02em;
  }
  .num-word {
    font-weight: 500; font-size: 5.6cqw; line-height: 1.1;
    color: #1e293b; text-align: center;
  }

  /* Halaman kanan: kumpulan objek */
  .page-right {
    display: flex; align-items: center; justify-content: center;
    overflow: hidden; padding: 1.5cqw;
  }
  .objects {
    display: flex; flex-wrap: wrap; justify-content: center; align-content: center;
  }
  .obj {
    width: var(--cell); height: var(--cell);
    display: flex; align-items: center; justify-content: center;
  }
  .obj img {
    max-width: 92%; max-height: 92%; object-fit: contain;
    mix-blend-mode: multiply;
    filter: brightness(1.04);
    clip-path: inset(1% 3.5% 1% 1%);
  }
  .obj .fallback {
    width: 70%; height: 70%; border-radius: 50%;
    background: #fbcfe8; color: #9d174d;
    display: flex; align-items: center; justify-content: center;
    font-size: calc(var(--cell) * .2); text-align: center; line-height: 1;
  }
</style>
</head>
<body>

<div class="stage">

  <button class="round-btn" id="btnSound" aria-label="Suara aktif" aria-pressed="true">
    <svg viewBox="0 0 64 64" fill="#fff">
      <path d="M8 24h12l14-12v40L20 40H8z"/>
      <g id="waves">
        <path d="M41 22c4 3 6 6 6 10s-2 7-6 10" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
        <path d="M48 14c7 5 11 10 11 18s-4 13-11 18" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
      </g>
      <g id="muteSlash" style="display:none" stroke-linecap="round">
        <line x1="10" y1="8" x2="56" y2="56" stroke="#22c55e" stroke-width="13"/>
        <line x1="10" y1="8" x2="56" y2="56" stroke="#fff" stroke-width="6"/>
      </g>
    </svg>
  </button>

  <!-- Tombol kembali: pulang ke menu Materi Angka -->
  <button class="round-btn" id="btnBack" aria-label="Kembali ke menu Materi Angka">
    <svg viewBox="0 0 64 64" fill="#fff">
      <path d="M26 10 4 30l22 20V38c14 0 24 3 32 16 0-18-8-30-32-32z"/>
    </svg>
  </button>

  <button class="arrow-btn" id="btnPrev" aria-label="Sebelumnya">
    <svg viewBox="0 0 120 140">
      <path d="M2 68 Q0 62 6 59 L108 2 Q122 -2 120 12 L88 68 L120 128 Q122 142 108 138 L6 77 Q2 74 2 68Z" fill="#facc15"/>
    </svg>
  </button>

  <div class="card">
    <svg class="bg" id="cardBg" viewBox="0 0 730 490" preserveAspectRatio="none"></svg>
    <div class="content">
      <div class="page-left">
        <div class="num" id="num">1</div>
        <div class="num-word" id="numWord">Satu</div>
      </div>
      <div class="page-right">
        <div class="objects" id="objects"></div>
      </div>
    </div>
  </div>

  <button class="arrow-btn" id="btnNext" aria-label="Berikutnya">
    <svg viewBox="0 0 120 140" style="transform:scaleX(-1)">
      <path d="M2 68 Q0 62 6 59 L108 2 Q122 -2 120 12 L88 68 L120 128 Q122 142 108 138 L6 77 Q2 74 2 68Z" fill="#facc15"/>
    </svg>
  </button>
</div>

<script>
/* ================= DATA ANGKA 1-30 =================
   Objek dipilih acak (sudah diacak tetap, tidak berurutan).
   Gambar memakai foto yang sama dengan halaman huruf (folder "gambar/").
   Ganti objek angka tertentu cukup dengan mengubah baris di bawah.
   Catatan: nama file harus SAMA PERSIS dengan yang ada di folder gambar
   (termasuk ekstensinya: .jpeg / .jpg / .png). */
const objekAngka = [
  ["Vas",     "gambar/vas.jpeg"],       // 1
  ["Kucing",  "gambar/kucing.jpeg"],    // 2
  ["Donat",   "gambar/donat.jpeg"],     // 3
  ["Bola",    "gambar/bola.jpeg"],      // 4
  ["Topi",    "gambar/topi.jpeg"],      // 5
  ["Apel",    "gambar/apel.jpeg"],      // 6
  ["Pisang",  "gambar/pisang.jpeg"],    // 7
  ["Ikan",    "gambar/ikan.jpeg"],      // 8
  ["Mobil",   "gambar/mobil.jpeg"],     // 9
  ["Jambu",   "gambar/jambu.jpeg"],     // 10
  ["Wortel",  "gambar/wortel.jpeg"],    // 11
  ["Celana",  "gambar/celana.jpeg"],    // 12
  ["Nanas",   "gambar/nanas.jpeg"],     // 13
  ["Zebra",   "gambar/zebra.jpeg"],     // 14
  ["Sapi",    "gambar/sapi.jpeg"],      // 15
  ["Foto",    "gambar/foto.jpeg"],      // 16
  ["Apel",    "gambar/apel.jpeg"],      // 17
  ["Gajah",   "gambar/gajah.jpeg"],     // 18
  ["Yoyo",    "gambar/yoyo.jpeg"],      // 19
  ["Uang",    "gambar/uang.jpeg"],      // 20
  ["Rusa",    "gambar/rusa.jpeg"],      // 21
  ["Obor",    "gambar/obor.jpeg"],      // 22
  ["Lumba",   "gambar/lumba.jpeg"],     // 23
  ["Elang",   "gambar/elang.jpeg"],     // 24
  ["Harimau", "gambar/harimau.jpeg"],   // 25
  ["Xilofon", "gambar/xilofon.jpeg"],   // 26
  ["Qur'an",  "gambar/qur'an.jpeg"],    // 27  (nama file di folder: qur'an)
  ["Bola",    "gambar/bola.jpeg"],      // 28
  ["Donat",   "gambar/donat.jpeg"],     // 29
  ["Pisang",  "gambar/pisang.jpeg"],    // 30
];

const satuan = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan"];
function terbilang(n) {
  if (n < 10) return satuan[n];
  if (n === 10) return "Sepuluh";
  if (n === 11) return "Sebelas";
  if (n < 20) return satuan[n - 10] + " Belas";
  const p = Math.floor(n / 10), s = n % 10;
  return satuan[p] + " Puluh" + (s ? " " + satuan[s] : "");
}

/* ================= Kartu: border bergelombang biru + spiral ================= */
(function drawCard() {
  const svg = document.getElementById('cardBg');
  const NS = 'http://www.w3.org/2000/svg';
  const W = 730, H = 490;
  const el = (n, a, p = svg) => {
    const e = document.createElementNS(NS, n);
    for (const k in a) e.setAttribute(k, a[k]);
    p.appendChild(e); return e;
  };

  const dark = '#1d4ed8', inset = 13, r = 14, step = 25;
  el('rect', { x: inset, y: inset, width: W - inset*2, height: H - inset*2, fill: dark });
  const nx = Math.round((W - inset*2) / step), ny = Math.round((H - inset*2) / step);
  for (let i = 0; i <= nx; i++) {
    const x = inset + i * (W - inset*2) / nx;
    el('circle', { cx: x, cy: inset, r, fill: dark });
    el('circle', { cx: x, cy: H - inset, r, fill: dark });
  }
  for (let j = 0; j <= ny; j++) {
    const y = inset + j * (H - inset*2) / ny;
    el('circle', { cx: inset, cy: y, r, fill: dark });
    el('circle', { cx: W - inset, cy: y, r, fill: dark });
  }

  el('rect', { x: 24, y: 24, width: W - 48, height: H - 48, rx: 4, fill: '#3b82f6' });
  el('rect', { x: 33, y: 33, width: W - 66, height: H - 66, rx: 2, fill: '#dbe8fe' });

  // Spiral buku di tengah
  const cx = W / 2;
  el('rect', { x: cx - 1, y: 33, width: 2, height: H - 66, fill: '#bfd0ee' });
  const rings = 21, y0 = 40, y1 = H - 40, gap = (y1 - y0) / (rings - 1);
  for (let i = 0; i < rings; i++) {
    const y = y0 + i * gap;
    el('ellipse', { cx, cy: y, rx: 13, ry: 5.5, fill: 'none', stroke: '#555', 'stroke-width': 2 });
    el('ellipse', { cx: cx - 8, cy: y, rx: 2.6, ry: 2.6, fill: '#222' });
    el('ellipse', { cx: cx + 8, cy: y, rx: 2.6, ry: 2.6, fill: '#222' });
  }

  // Goresan biru dekoratif
  const blue = '#4f6df5';
  const marks = (tx, ty, rot) => {
    const g = el('g', { transform: `translate(${tx} ${ty}) rotate(${rot})`, stroke: blue,
                        'stroke-width': 9, 'stroke-linecap': 'round' });
    el('line', { x1: 0,  y1: 0,  x2: 4,  y2: 24 }, g);
    el('line', { x1: 15, y1: -4, x2: 18, y2: 26 }, g);
    el('line', { x1: 30, y1: -8, x2: 32, y2: 22 }, g);
  };
  marks(56, 62, 18);
  marks(655, 418, 18);
})();

/* ================= Logika ================= */
let n = 1;                       // angka sekarang (1-30)
let soundOn = true;
const $ = id => document.getElementById(id);

function render() {
  const [nama, src] = objekAngka[n - 1];
  $('num').textContent = n;
  $('numWord').textContent = terbilang(n);

  // Hitung susunan kolom/baris agar semua objek muat rapi
  const cols = Math.ceil(Math.sqrt(n * 0.8));
  const rows = Math.ceil(n / cols);
  const cell = Math.min(40 / cols, 52 / rows, 24);   // dalam cqw

  const box = $('objects');
  box.style.width = (cols * cell) + 'cqw';
  box.style.setProperty('--cell', cell + 'cqw');
  box.innerHTML = '';
  for (let i = 0; i < n; i++) {
    const d = document.createElement('div');
    d.className = 'obj';
    const img = new Image();
    img.alt = nama;
    img.onerror = () => {
      d.innerHTML = '';
      const f = document.createElement('div');
      f.className = 'fallback'; f.textContent = nama;
      d.appendChild(f);
    };
    img.src = src;
    d.appendChild(img);
    box.appendChild(d);
  }
}

function speak() {
  if (!('speechSynthesis' in window)) return;
  speechSynthesis.cancel();
  const nama = objekAngka[n - 1][0];
  const u = new SpeechSynthesisUtterance(`${terbilang(n)}. ${n} ${nama}`);
  u.lang = 'id-ID'; u.rate = .85;
  const v = speechSynthesis.getVoices().find(v => v.lang && v.lang.toLowerCase().startsWith('id'));
  if (v) u.voice = v;
  speechSynthesis.speak(u);
}

function go(step) {
  n = ((n - 1 + step + 30) % 30) + 1;
  render();
  if (soundOn) speak();
}

function updateSoundBtn() {
  $('waves').style.display     = soundOn ? '' : 'none';
  $('muteSlash').style.display = soundOn ? 'none' : '';
  $('btnSound').setAttribute('aria-pressed', soundOn);
  $('btnSound').setAttribute('aria-label', soundOn ? 'Suara aktif' : 'Suara mati');
}

$('btnNext').onclick = () => go(1);
$('btnPrev').onclick = () => go(-1);

// Tombol kembali -> materi.php, langsung buka layar "Materi Angka"
$('btnBack').onclick = () => {
  if ('speechSynthesis' in window) speechSynthesis.cancel();
  window.location.href = 'materi.php#angka';
};

$('btnSound').onclick = () => {
  soundOn = !soundOn;
  updateSoundBtn();
  if (soundOn) speak();
  else if ('speechSynthesis' in window) speechSynthesis.cancel();
};
document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight') go(1);
  if (e.key === 'ArrowLeft')  go(-1);
});

// Geser di layar sentuh
let startX = 0;
document.addEventListener('touchstart', e => startX = e.touches[0].clientX);
document.addEventListener('touchend', e => {
  const dx = e.changedTouches[0].clientX - startX;
  if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
});

if ('speechSynthesis' in window) {
  speechSynthesis.getVoices();
  speechSynthesis.onvoiceschanged = () => {};
}
updateSoundBtn();
render();
</script>
</body>
</html>