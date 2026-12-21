<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Belajar Warna</title>
<!-- Font Fredoka dari Google Fonts (perlu internet). Kalau offline otomatis pakai font cadangan. -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }
  body {
    background: var(--page-bg);   /* sisi gelap di kiri-kanan-atas-bawah, sama seperti materi.php */
    display: flex; align-items: center; justify-content: center;
    font-family: 'Fredoka', 'Arial Rounded MT Bold', 'Trebuchet MS', sans-serif;
    overflow: hidden;
    -webkit-tap-highlight-color: transparent;
    user-select: none; -webkit-user-select: none;
  }

  /* Ukuran panggung disamakan dengan materi.php (menyesuaikan lebar DAN tinggi jendela) */
  :root { --pad: 20px; --page-bg: #0f1115; }
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 912 / 616;
    background: #daf3cb;
    border-radius: 6px;
    container-type: size;
    overflow: hidden;
  }

  /* ===== Tombol bulat pink (suara & kembali) ===== */
  .round-btn {
    position: absolute; top: 8.5%;
    width: 8.3cqw; aspect-ratio: 1;
    border: none; border-radius: 50%;
    background: #ff9b9b;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: transform .12s;
  }
  .round-btn:active { transform: scale(.9); }
  .round-btn svg { width: 58%; height: 58%; }
  #btnSound { left: 9.2cqw; }
  #btnBack  { right: 9.2cqw; }

  /* ===== Grid warna ===== */
  .grid {
    position: absolute; left: 0; right: 0; top: 24%; bottom: 6%;
    display: grid;
    grid-template-columns: repeat(3, 14cqw);
    justify-content: center;
    column-gap: 8cqw; row-gap: 3cqw;
    align-content: start;
    animation: fade .35s ease;
  }
  @keyframes fade { from { opacity: 0; transform: translateY(1.5cqw); } to { opacity: 1; transform: none; } }

  .item {
    background: none; border: none; cursor: pointer;
    display: flex; flex-direction: column; align-items: center;
    font-family: inherit; transition: transform .12s;
  }
  .item:active { transform: scale(.94); }
  .item.pop .swatch { animation: pop .45s ease; }
  @keyframes pop { 0% { transform: scale(1); } 35% { transform: scale(1.12); } 100% { transform: scale(1); } }

  .swatch {
    width: 14cqw; height: 14cqw;
    border: .35cqw solid; border-radius: .3cqw;
    box-shadow: inset 0 0 0 .3cqw rgba(255,255,255,.12);
  }
  .label {
    margin-top: .6cqw;
    font-weight: 700; font-size: 3.4cqw; line-height: 1.1;
    color: #0c2a94; white-space: nowrap;
  }

  /* ===== Tombol NEXT / PREV (kuning) ===== */
  .nav-btn {
    position: absolute; bottom: 4.5%;
    height: 7.2cqw; padding: 0 2.2cqw;
    border: none; border-radius: 4cqw;
    background: #facc15; color: #fff;
    box-shadow: 0 .6cqw 0 #3d3d3d;
    display: flex; align-items: center; gap: 1.2cqw;
    font-family: inherit; font-weight: 700; font-size: 3cqw; letter-spacing: .05em;
    cursor: pointer; transition: transform .12s;
    text-shadow: 0 .15cqw 0 rgba(0,0,0,.25);
  }
  .nav-btn:active { transform: translateY(.3cqw) scale(.96); }
  .nav-btn .circ {
    width: 4.6cqw; height: 4.6cqw; border-radius: 50%; background: #fff;
    display: flex; align-items: center; justify-content: center;
  }
  .nav-btn .circ svg { width: 70%; height: 70%; }
  #btnNext { right: 4.5cqw; }
  #btnPrev { left: 4.5cqw; flex-direction: row-reverse; }
  .nav-btn[hidden] { display: none; }

  /* ===== Titik halaman ===== */
  .dots {
    position: absolute; left: 0; right: 0; bottom: 3.2%;
    display: flex; justify-content: center; gap: 1.2cqw;
  }
  .dot { width: 1.5cqw; height: 1.5cqw; border-radius: 50%; background: #b3d3a2; transition: background .2s; }
  .dot.on { background: #0c2a94; }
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
        <line x1="10" y1="8" x2="56" y2="56" stroke="#ff9b9b" stroke-width="13"/>
        <line x1="10" y1="8" x2="56" y2="56" stroke="#fff" stroke-width="6"/>
      </g>
    </svg>
  </button>

  <!-- Tombol kembali ke halaman pilihan materi (materi.php) -->
  <button class="round-btn" id="btnBack" aria-label="Kembali ke menu Materi">
    <svg viewBox="0 0 64 64" fill="#fff">
      <path d="M26 10 4 30l22 20V38c14 0 24 3 32 16 0-18-8-30-32-32z"/>
    </svg>
  </button>

  <div class="grid" id="grid"></div>

  <button class="nav-btn" id="btnPrev" aria-label="Slide sebelumnya" hidden>
    <span>PREV</span>
    <span class="circ">
      <svg viewBox="0 0 24 24" fill="none" stroke="#3d3d3d" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" style="transform:scaleX(-1)"><path d="M4 12h15M13 5l7 7-7 7"/></svg>
    </span>
  </button>
  <button class="nav-btn" id="btnNext" aria-label="Slide berikutnya">
    <span>NEXT</span>
    <span class="circ">
      <svg viewBox="0 0 24 24" fill="none" stroke="#3d3d3d" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15M13 5l7 7-7 7"/></svg>
    </span>
  </button>

  <div class="dots" id="dots"></div>
</div>

<script>
/* ================= DATA WARNA: 3 slide x 6 warna = 18 =================
   name  : nama yang ditampilkan & diucapkan
   color : warna kotak
   border: warna garis tepi kotak */
const slides = [
  [ // Slide 1
    { name: "Hitam",  color: "#2b3335", border: "#161b1c" },
    { name: "Merah",  color: "#ff5252", border: "#c13a3a" },
    { name: "Hijau",  color: "#26a69a", border: "#0b6b60" },
    { name: "Oranye", color: "#ffa726", border: "#f4511e" },
    { name: "Ungu",   color: "#ab47bc", border: "#6a1b9a" },
    { name: "Biru",   color: "#42a5f5", border: "#1565c0" },
  ],
  [ // Slide 2
    { name: "Kuning",     color: "#ffeb3b", border: "#e0b800" },
    { name: "Putih",      color: "#ffffff", border: "#b9b9b9" },
    { name: "Merah Muda", color: "#f8a5c2", border: "#d9567f" },
    { name: "Cokelat",    color: "#8d5a3b", border: "#5a3720" },
    { name: "Abu-abu",    color: "#9e9e9e", border: "#6b6b6b" },
    { name: "Biru Muda",  color: "#81d4fa", border: "#2b9bd6" },
  ],
  [ // Slide 3
    { name: "Hijau Muda", color: "#9ccc65", border: "#5f8f2a" },
    { name: "Emas",       color: "#d4af37", border: "#9a7b17" },
    { name: "Perak",      color: "#c0c0c0", border: "#8a8a8a" },
    { name: "Krem",       color: "#f5e6c4", border: "#cdb98a" },
    { name: "Marun",      color: "#800020", border: "#4d0013" },
    { name: "Tosca",      color: "#1de9d6", border: "#0aa89a" },
  ],
];

let cur = 0;
let soundOn = true;
const $ = id => document.getElementById(id);

/* ================= Suara ================= */
function say(text) {
  if (!soundOn || !('speechSynthesis' in window)) return;
  speechSynthesis.cancel();
  const u = new SpeechSynthesisUtterance(text);
  u.lang = 'id-ID'; u.rate = .85;
  const v = speechSynthesis.getVoices().find(v => v.lang && v.lang.toLowerCase().startsWith('id'));
  if (v) u.voice = v;
  speechSynthesis.speak(u);
}

/* ================= Tampilan ================= */
function render() {
  const grid = $('grid');
  grid.style.animation = 'none'; void grid.offsetWidth; grid.style.animation = '';   // ulang animasi fade
  grid.innerHTML = '';

  slides[cur].forEach(w => {
    const b = document.createElement('button');
    b.className = 'item';
    b.setAttribute('aria-label', w.name);
    b.innerHTML = `<span class="swatch" style="background:${w.color};border-color:${w.border}"></span>
                   <span class="label">${w.name}</span>`;
    b.onclick = () => {
      say(w.name);
      b.classList.remove('pop'); void b.offsetWidth; b.classList.add('pop');
    };
    grid.appendChild(b);
  });

  $('btnPrev').hidden = cur === 0;
  $('btnNext').hidden = cur === slides.length - 1;

  $('dots').innerHTML = slides.map((_, i) => `<span class="dot${i === cur ? ' on' : ''}"></span>`).join('');
}

function goTo(n) {
  if (n < 0 || n > slides.length - 1) return;
  if ('speechSynthesis' in window) speechSynthesis.cancel();
  cur = n;
  render();
}

/* ================= Tombol ================= */
$('btnNext').onclick = () => goTo(cur + 1);
$('btnPrev').onclick = () => goTo(cur - 1);

// Kembali ke materi.php (layar "Mau belajar apa?")
$('btnBack').onclick = () => {
  if ('speechSynthesis' in window) speechSynthesis.cancel();
  window.location.href = 'materi.php';
};

function updateSoundBtn() {
  $('waves').style.display     = soundOn ? '' : 'none';
  $('muteSlash').style.display = soundOn ? 'none' : '';
  $('btnSound').setAttribute('aria-pressed', soundOn);
  $('btnSound').setAttribute('aria-label', soundOn ? 'Suara aktif' : 'Suara mati');
}
$('btnSound').onclick = () => {
  soundOn = !soundOn;
  updateSoundBtn();
  if (!soundOn && 'speechSynthesis' in window) speechSynthesis.cancel();
};

document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight') goTo(cur + 1);
  if (e.key === 'ArrowLeft')  goTo(cur - 1);
});

// Geser di layar sentuh
let startX = 0;
document.addEventListener('touchstart', e => { startX = e.touches[0].clientX; });
document.addEventListener('touchend', e => {
  const dx = e.changedTouches[0].clientX - startX;
  if (Math.abs(dx) > 60) goTo(dx < 0 ? cur + 1 : cur - 1);
});

if ('speechSynthesis' in window) {
  speechSynthesis.getVoices();
  speechSynthesis.onvoiceschanged = () => speechSynthesis.getVoices();
}
updateSoundBtn();
render();
</script>
</body>
</html>