<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Belajar Alfabet A-Z</title>
<!-- Font: Fredoka (huruf besar/kecil) & Poppins (nama objek). Perlu internet. -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Poppins:wght@800&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }
  body {
    background: var(--page-bg);   /* sisi gelap di kiri-kanan-atas-bawah, sama seperti materi.php */
    display: flex; align-items: center; justify-content: center;
    font-family: 'Fredoka', 'Arial Rounded MT Bold', sans-serif;
    overflow: hidden;
  }

  /* Ukuran panggung disamakan dengan materi.php (rasio 16:10, menyesuaikan
     lebar DAN tinggi jendela), jadi pas di tablet maupun laptop. */
  :root { --pad: 20px; --page-bg: #0f1115; --stage-bg: #fdf0bf; }
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 16 / 10;
    display: flex; align-items: center; justify-content: space-between;
    background: var(--stage-bg);   /* kotak kuning = area belajar */
    overflow: hidden;
  }

  /* ===== Tombol bulat biru (suara & kembali) ===== */
  .round-btn {
    position: absolute; top: 5%;
    width: 8.7%; aspect-ratio: 1;
    border: none; border-radius: 50%;
    background: #8fd3f7;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: transform .12s;
  }
  .round-btn:active { transform: scale(.92); }
  .round-btn svg { width: 56%; height: 56%; }
  #btnSound { left: 6.8%; }
  #btnBack  { right: 6.8%; }

  /* ===== Panah hijau ===== */
  .arrow-btn {
    background: none; border: none; cursor: pointer;
    width: 11%; transition: transform .12s; flex: none;
  }
  .arrow-btn:active { transform: scale(.9); }
  .arrow-btn svg { width: 100%; height: auto; display: block; }

  /* ===== Kartu ===== */
  .card {
    position: relative;
    width: 67.6%;
    aspect-ratio: 730 / 490;
    margin-top: 3%;
    container-type: size;           /* semua ukuran isi pakai cqw = % lebar kartu */
  }
  .card > svg.bg { position: absolute; inset: 0; width: 100%; height: 100%; }

  .content {
    position: absolute;
    left: 4.5%; right: 4.5%; top: 6.7%; bottom: 6.7%;
    display: grid; grid-template-columns: 1fr 1fr;
  }

  /* Halaman kiri: huruf (ukuran TETAP untuk semua huruf, muat sampai M/W) */
  .page-left {
    display: flex; align-items: flex-end; justify-content: center;
    white-space: nowrap; overflow: hidden;
    padding: 0 3cqw 3cqw;
    color: #d10a0a;
    line-height: 1;
  }
  .letter-big   { font-weight: 600; font-size: 29cqw; line-height: .85; letter-spacing: -.03em; }
  .letter-small { font-weight: 600; font-size: 18cqw; line-height: .85; color: #ee3030; margin-left: -.01em; }

  /* Halaman kanan: frame foto + nama, ukuran TETAP semua huruf */
  .page-right {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 2cqw; overflow: hidden;
  }

  /* ===== FRAME FOTO OBJEK (ukuran tetap) ===== */
  .photo-frame {
    flex: none;
    width: 36cqw; height: 34cqw;
    border: 3px dashed #e8a3b2;
    border-radius: 18px;
    background: rgba(255,255,255,.55);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden; position: relative;
  }
  .photo-frame img {
    height: 100%; width: auto; max-width: 100%;   /* kotak gambar = ukuran foto asli, jadi crop pas */
    object-fit: contain; display: none;
    mix-blend-mode: multiply;      /* latar putih foto menyatu dengan halaman pink */
    filter: brightness(1.04);      /* putihkan sisa abu-abu tipis dari JPEG */
    clip-path: inset(1% 3.5% 1% 1%);   /* potong tepi foto (atas, kanan, bawah, kiri) agar garis abu-abu hilang */
  }
  .photo-frame.has-img { border-color: transparent; background: none; }
  .photo-frame.has-img img { display: block; }
  .photo-frame .hint {
    font-size: 2.2cqw; color: #d38a9b; font-weight: 500; text-align: center;
  }
  .photo-frame.has-img .hint { display: none; }

  .word {
    flex: none;
    height: 9cqw; width: 100%;
    display: flex; align-items: center; justify-content: center;
    white-space: nowrap;
    font-family: 'Poppins', sans-serif; font-weight: 800;
    font-size: 7.2cqw; color: #111; line-height: 1;
  }
</style>
</head>
<body>

<div class="stage">

  <!-- Tombol suara -->
  <button class="round-btn" id="btnSound" aria-label="Suara aktif" aria-pressed="true">
    <svg viewBox="0 0 64 64" fill="#fff">
      <path d="M8 24h12l14-12v40L20 40H8z"/>
      <g id="waves">
        <path d="M41 22c4 3 6 6 6 10s-2 7-6 10" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
        <path d="M48 14c7 5 11 10 11 18s-4 13-11 18" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
      </g>
      <g id="muteSlash" style="display:none" stroke-linecap="round">
        <line x1="10" y1="8" x2="56" y2="56" stroke="#8fd3f7" stroke-width="13"/>
        <line x1="10" y1="8" x2="56" y2="56" stroke="#fff" stroke-width="6"/>
      </g>
    </svg>
  </button>

  <!-- Tombol kembali ke menu Materi Huruf -->
  <button class="round-btn" id="btnBack" aria-label="Kembali ke menu Materi Huruf">
    <svg viewBox="0 0 64 64" fill="#fff">
      <path d="M26 10 4 30l22 20V38c14 0 24 3 32 16 0-18-8-30-32-32z"/>
    </svg>
  </button>

  <!-- Panah kiri -->
  <button class="arrow-btn" id="btnPrev" aria-label="Sebelumnya">
    <svg viewBox="0 0 120 140">
      <path d="M2 68 Q0 62 6 59 L108 2 Q122 -2 120 12 L88 68 L120 128 Q122 142 108 138 L6 77 Q2 74 2 68Z" fill="#86bf3f"/>
    </svg>
  </button>

  <!-- Kartu -->
  <div class="card">
    <svg class="bg" id="cardBg" viewBox="0 0 730 490" preserveAspectRatio="none"></svg>

    <div class="content">
      <div class="page-left">
        <span class="letter-big"   id="letterBig">A</span>
        <span class="letter-small" id="letterSmall">a</span>
      </div>
      <div class="page-right">
        <div class="photo-frame" id="photoFrame">
          <img id="photoImg" alt="">
          <span class="hint">Letakkan foto<br>objek di sini</span>
        </div>
        <div class="word" id="word">Apel</div>
      </div>
    </div>
  </div>

  <!-- Panah kanan -->
  <button class="arrow-btn" id="btnNext" aria-label="Berikutnya">
    <svg viewBox="0 0 120 140" style="transform:scaleX(-1)">
      <path d="M2 68 Q0 62 6 59 L108 2 Q122 -2 120 12 L88 68 L120 128 Q122 142 108 138 L6 77 Q2 74 2 68Z" fill="#86bf3f"/>
    </svg>
  </button>
</div>

<script>
/* ================= DATA A-Z =================
   Isi `img` dengan path foto, contoh: "gambar/apel.jpeg"
   Kosongkan ("") untuk menampilkan frame kosong. */
const data = [
  { word: "Apel",     img: "gambar/apel.jpeg" },
  { word: "Bola",     img: "gambar/bola.jpeg" },
  { word: "Celana",   img: "gambar/celana.jpeg" },
  { word: "Donat",    img: "gambar/donat.jpeg" },
  { word: "Elang",    img: "gambar/elang.jpeg" },
  { word: "Foto",     img: "gambar/foto.jpeg" },
  { word: "Gajah",    img: "gambar/gajah.jpeg" },
  { word: "Harimau",  img: "gambar/harimau.jpeg" },
  { word: "Ikan",     img: "gambar/ikan.jpeg" },
  { word: "Jambu",    img: "gambar/jambu.jpeg" },
  { word: "Kucing",   img: "gambar/kucing.jpeg" },
  { word: "Lumba",    img: "gambar/lumba.jpeg" },
  { word: "Mobil",    img: "gambar/mobil.jpeg" },
  { word: "Nanas",    img: "gambar/nanas.jpeg" },
  { word: "Obor",     img: "gambar/obor.jpeg" },
  { word: "Pisang",   img: "gambar/pisang.jpeg" },
  { word: "Qur'an",   img: "gambar/qur'an.jpeg" },
  { word: "Rusa",     img: "gambar/rusa.jpeg" },
  { word: "Sapi",     img: "gambar/sapi.jpeg" },
  { word: "Topi",     img: "gambar/topi.jpeg" },
  { word: "Uang",     img: "gambar/uang.jpeg" },
  { word: "Vas",      img: "gambar/vas.jpeg" },
  { word: "Wortel",   img: "gambar/wortel.jpeg" },
  { word: "Xilofon",  img: "gambar/xilofon.jpeg" },
  { word: "Yoyo",     img: "gambar/yoyo.jpeg" },
  { word: "Zebra",    img: "gambar/zebra.jpeg" },
];

/* ================= Border bergelombang + spiral ================= */
(function drawCard() {
  const svg = document.getElementById('cardBg');
  const NS = 'http://www.w3.org/2000/svg';
  const W = 730, H = 490;
  const el = (n, a, p = svg) => {
    const e = document.createElementNS(NS, n);
    for (const k in a) e.setAttribute(k, a[k]);
    p.appendChild(e); return e;
  };

  // Border luar bergelombang (merah tua)
  const dark = '#b3262c', inset = 13, r = 14, step = 25;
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

  // Bingkai dalam (merah muda tua) + halaman
  el('rect', { x: 24, y: 24, width: W - 48, height: H - 48, rx: 4, fill: '#dd6a6c' });
  el('rect', { x: 33, y: 33, width: W - 66, height: H - 66, rx: 2, fill: '#fdeef1' });

  // Spiral buku di tengah
  const cx = W / 2;
  el('rect', { x: cx - 1, y: 33, width: 2, height: H - 66, fill: '#e9cfd5' });
  const rings = 21, y0 = 40, y1 = H - 40, gap = (y1 - y0) / (rings - 1);
  for (let i = 0; i < rings; i++) {
    const y = y0 + i * gap;
    el('ellipse', { cx, cy: y, rx: 13, ry: 5.5, fill: 'none', stroke: '#444', 'stroke-width': 2 });
    el('ellipse', { cx: cx - 8, cy: y, rx: 2.6, ry: 2.6, fill: '#222' });
    el('ellipse', { cx: cx + 8, cy: y, rx: 2.6, ry: 2.6, fill: '#222' });
  }

  // Goresan pink dekoratif
  const pink = '#ec5a93';
  const marks = (tx, ty, rot) => {
    const g = el('g', { transform: `translate(${tx} ${ty}) rotate(${rot})`, stroke: pink,
                        'stroke-width': 9, 'stroke-linecap': 'round' });
    el('line', { x1: 0,  y1: 0, x2: 4,  y2: 24 }, g);
    el('line', { x1: 15, y1: -4, x2: 18, y2: 26 }, g);
    el('line', { x1: 30, y1: -8, x2: 32, y2: 22 }, g);
  };
  marks(56, 62, 18);
  marks(655, 418, 18);
})();

/* ================= Logika kartu ================= */
let idx = 0;
const $ = id => document.getElementById(id);

function render() {
  const d = data[idx];
  const L = String.fromCharCode(65 + idx);
  $('letterBig').textContent = L;
  $('letterSmall').textContent = L.toLowerCase();
  $('word').textContent = d.word;

  const frame = $('photoFrame'), img = $('photoImg');
  if (d.img) { img.src = d.img; img.alt = d.word; frame.classList.add('has-img'); }
  else       { img.removeAttribute('src');          frame.classList.remove('has-img'); }
}
let soundOn = true;          // default: suara ON

function speak() {
  if (!('speechSynthesis' in window)) return;
  speechSynthesis.cancel();
  const L = String.fromCharCode(65 + idx);
  const u = new SpeechSynthesisUtterance(`${L}, ${data[idx].word}`);   // contoh: "A, Apel"
  u.lang = 'id-ID'; u.rate = .85;
  const v = speechSynthesis.getVoices().find(v => v.lang && v.lang.toLowerCase().startsWith('id'));
  if (v) u.voice = v;
  speechSynthesis.speak(u);
}

function go(n) {
  idx = (idx + n + data.length) % data.length;
  render();
  if (soundOn) speak();       // otomatis bersuara tiap pindah huruf
}

function updateSoundBtn() {
  $('waves').style.display     = soundOn ? '' : 'none';
  $('muteSlash').style.display = soundOn ? 'none' : '';
  $('btnSound').setAttribute('aria-pressed', soundOn);
  $('btnSound').setAttribute('aria-label', soundOn ? 'Suara aktif' : 'Suara mati');
}

$('btnNext').onclick = () => go(1);
$('btnPrev').onclick = () => go(-1);

// Kembali ke materi.php, langsung buka layar "Materi Huruf"
$('btnBack').onclick = () => {
  if ('speechSynthesis' in window) speechSynthesis.cancel();
  window.location.href = 'materi.php#huruf';
};

$('btnSound').onclick = () => {
  soundOn = !soundOn;
  updateSoundBtn();
  if (soundOn) speak();                                   // ON: langsung bunyikan huruf sekarang
  else if ('speechSynthesis' in window) speechSynthesis.cancel();   // OFF: hentikan suara
};
document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight') go(1);
  if (e.key === 'ArrowLeft')  go(-1);
});

if ('speechSynthesis' in window) speechSynthesis.getVoices();   // pancing load daftar suara
updateSoundBtn();
render();
</script>
</body>
</html>