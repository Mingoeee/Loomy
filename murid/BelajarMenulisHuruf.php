<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Belajar Menulis Huruf A-Z</title>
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

  /* Area kerja: semua posisi memakai persen, jadi proporsi selalu sama */
  /* Ukuran panggung disamakan dengan materi.php (menyesuaikan lebar DAN tinggi jendela) */
  :root { --pad: 20px; --page-bg: #0f1115; --stage-bg: #fdf0bf; }
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 775 / 484;
    background: var(--stage-bg);   /* kotak kuning = area belajar */
    overflow: hidden;
  }

  /* ===== Tombol kembali (bulat biru, kanan atas) ===== */
  .round-btn {
    position: absolute; top: 5.8%; right: 5%;
    width: 8.8%; aspect-ratio: 1;
    border: none; border-radius: 50%;
    background: #8fd3f7;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: transform .12s; text-decoration: none;
  }
  .round-btn:active { transform: scale(.92); }
  .round-btn svg { width: 56%; height: 56%; }

  /* ===== Panah hijau kiri & kanan ===== */
  .arrow-btn {
    position: absolute; top: 58%; transform: translateY(-50%);
    width: 14%; background: none; border: none; cursor: pointer;
    transition: transform .12s;
  }
  .arrow-btn:active { transform: translateY(-50%) scale(.9); }
  .arrow-btn svg { width: 100%; height: auto; display: block; }
  #btnPrev { left: 2.6%; }
  #btnNext { right: 2.6%; }

  /* ===== Kartu satu halaman ===== */
  .card {
    position: absolute;
    left: 19.4%; top: 25.4%;
    width: 61.4%;
    aspect-ratio: 730 / 490;
  }
  .card > svg.bg { position: absolute; inset: 0; width: 100%; height: 100%; }

  .content {
    position: absolute;
    left: 4.5%; right: 4.5%; top: 3%; bottom: 3%;
  }
  #letter {
    width: 100%; height: 100%; display: block; overflow: visible;
    touch-action: none;            /* layar tidak ikut bergeser saat anak menulis */
    cursor: pointer;
    transform-origin: 50% 50%;
  }
  /* efek "membal" kecil saat huruf selesai diisi */
  #letter.done { animation: pop .55s ease; }
  @keyframes pop { 0% { transform: scale(1); } 40% { transform: scale(1.06); } 100% { transform: scale(1); } }
  #btnClear { right: 15.3%; }
</style>
</head>
<body>

<div class="stage">

  <!-- Tombol kembali ke menu Materi Huruf -->
  <a class="round-btn" id="btnBack" href="materi.php#huruf" aria-label="Kembali ke menu Materi Huruf">
    <svg viewBox="0 0 64 64" fill="#fff">
      <path d="M26 10 4 30l22 20V38c14 0 24 3 32 16 0-18-8-30-32-32z"/>
    </svg>
  </a>

  <!-- Tombol hapus tulisan (ulangi) -->
  <button class="round-btn" id="btnClear" aria-label="Hapus tulisan">
    <svg viewBox="0 0 64 64" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round">
      <path d="M50 24A20 20 0 1 0 52 36"/>
      <path d="M52 10v16H36" fill="#fff"/>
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
      <svg id="letter" viewBox="-8 -10 116 152"></svg>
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
/* ================= DATA GORESAN HURUF A-Z =================
   Setiap huruf = daftar goresan, urut sesuai nomor 1, 2, 3 ...
   d   : jalur garis tengah (SVG path) pada kotak 100 x 130 */
const LETTERS = {
  A: [ { d: "M50 12 L14 118" },
       { d: "M50 12 L86 118" },
       { d: "M30 82 H70" } ],
  B: [ { d: "M22 12 V118" },
       { d: "M22 12 H52 C82 12 82 62 52 62 H22" },
       { d: "M22 62 H56 C90 62 90 118 56 118 H22" } ],
  C: [ { d: "M82 30 C70 6 18 6 18 65 C18 124 70 124 82 100" } ],
  D: [ { d: "M22 12 V118" },
       { d: "M22 12 H45 C98 12 98 118 45 118 H22" } ],
  E: [ { d: "M25 12 V118" },
       { d: "M25 12 H80" },
       { d: "M25 65 H70" },
       { d: "M25 118 H80" } ],
  F: [ { d: "M25 12 V118" },
       { d: "M25 12 H80" },
       { d: "M25 65 H70" } ],
  G: [ { d: "M82 30 C70 6 18 6 18 65 C18 124 82 124 82 82 H52" } ],
  H: [ { d: "M22 12 V118" },
       { d: "M78 12 V118" },
       { d: "M22 65 H78" } ],
  I: [ { d: "M50 12 V118" },
       { d: "M30 12 H70" },
       { d: "M30 118 H70" } ],
  J: [ { d: "M65 12 V85 C65 125 20 125 18 88" } ],
  K: [ { d: "M22 12 V118" },
       { d: "M78 12 L22 66" },
       { d: "M22 66 L80 118" } ],
  L: [ { d: "M25 12 V118 H80" } ],
  M: [ { d: "M15 118 V12" },
       { d: "M15 12 L50 80 L85 12" },
       { d: "M85 12 V118" } ],
  N: [ { d: "M20 118 V12" },
       { d: "M20 12 L80 118" },
       { d: "M80 118 V12" } ],
  O: [ { d: "M46 12 C14 12 14 118 50 118 C86 118 86 12 58 12" } ],
  P: [ { d: "M22 12 V118" },
       { d: "M22 12 H52 C88 12 88 68 52 68 H22" } ],
  Q: [ { d: "M46 12 C14 12 14 118 50 118 C86 118 86 12 58 12" },
       { d: "M60 90 L88 124" } ],
  R: [ { d: "M22 12 V118" },
       { d: "M22 12 H52 C88 12 88 66 52 66 H22" },
       { d: "M50 66 L82 118" } ],
  S: [ { d: "M80 30 C75 6 20 8 22 38 C24 62 78 62 78 90 C78 124 22 126 18 96" } ],
  T: [ { d: "M15 12 H85" },
       { d: "M50 12 V118" } ],
  U: [ { d: "M20 12 V80 C20 130 80 130 80 80 V12" } ],
  V: [ { d: "M15 12 L50 118" },
       { d: "M85 12 L50 118" } ],
  W: [ { d: "M8 12 L28 118 L50 40 L72 118 L92 12" } ],
  X: [ { d: "M18 12 L82 118" },
       { d: "M82 12 L18 118" } ],
  Y: [ { d: "M15 12 L50 65" },
       { d: "M85 12 L50 65" },
       { d: "M50 65 V118" } ],
  Z: [ { d: "M18 12 H82 L18 118 H82" } ],
};
const KEYS = Object.keys(LETTERS);   // ["A","B",...,"Z"]

/* ================= Border bergelombang (sama dengan flashcard) ================= */
(function drawCard() {
  const svg = document.getElementById('cardBg');
  const NS = 'http://www.w3.org/2000/svg';
  const W = 730, H = 490;
  const el = (n, a, p = svg) => {
    const e = document.createElementNS(NS, n);
    for (const k in a) e.setAttribute(k, a[k]);
    p.appendChild(e); return e;
  };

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

  el('rect', { x: 24, y: 24, width: W - 48, height: H - 48, rx: 4, fill: '#dd6a6c' });
  el('rect', { x: 33, y: 33, width: W - 66, height: H - 66, rx: 2, fill: '#fdeef1' });

  const pink = '#ec5a93';
  const marks = (tx, ty, rot) => {
    const g = el('g', { transform: `translate(${tx} ${ty}) rotate(${rot})`, stroke: pink,
                        'stroke-width': 9, 'stroke-linecap': 'round' });
    el('line', { x1: 0,  y1: 0,  x2: 4,  y2: 24 }, g);
    el('line', { x1: 15, y1: -4, x2: 18, y2: 26 }, g);
    el('line', { x1: 30, y1: -8, x2: 32, y2: 22 }, g);
  };
  marks(56, 62, 18);
  marks(655, 418, 18);
})();

/* ================= Gambar huruf + isian merah otomatis ================= */
const NS = 'http://www.w3.org/2000/svg';
const PEN_COLOR = '#e8141c';          // warna isian: merah
const letterSvg = document.getElementById('letter');
let idx = 0;
let S = [];                           // status tiap goresan huruf yang sedang tampil

function mk(name, attrs, parent) {
  const e = document.createElementNS(NS, name);
  for (const k in attrs) e.setAttribute(k, attrs[k]);
  if (parent) parent.appendChild(e);
  return e;
}

function renderLetter() {
  const data = LETTERS[KEYS[idx]];
  letterSvg.innerHTML = '';
  letterSvg.classList.remove('done');

  // kepala panah di ujung tiap goresan
  const defs = mk('defs', {}, letterSvg);
  const marker = mk('marker', { id: 'ah', markerUnits: 'userSpaceOnUse', markerWidth: 11, markerHeight: 11,
                                refX: 7, refY: 5.5, orient: 'auto' }, defs);
  mk('path', { d: 'M0 0 L11 5.5 L0 11 Z', fill: '#111' }, marker);

  const base = { fill: 'none', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' };

  // 1) garis tepi hitam  2) isi putih  3) garis putus-putus + panah
  data.forEach(s => mk('path', { ...base, d: s.d, stroke: '#111', 'stroke-width': 18 }, letterSvg));
  data.forEach(s => mk('path', { ...base, d: s.d, stroke: '#fff', 'stroke-width': 15 }, letterSvg));
  data.forEach(s => mk('path', { fill: 'none', d: s.d, stroke: '#111', 'stroke-width': 1.4,
                                 'stroke-dasharray': '4 3.2', 'marker-end': 'url(#ah)' }, letterSvg));

  // 4) lapisan merah (isian) per goresan, awalnya tersembunyi
  S = data.map(s => {
    const el = mk('path', { ...base, d: s.d, stroke: PEN_COLOR, 'stroke-width': 15 }, letterSvg);
    const len = el.getTotalLength();
    const N = Math.max(2, Math.round(len));       // ~1 titik per satuan
    const step = len / N;
    const pts = [];
    for (let i = 0; i <= N; i++) {
      const p = el.getPointAtLength(i * step);
      pts.push({ x: p.x, y: p.y });
    }
    el.style.display = 'none';
    return { el, len, N, step, pts, i: 0, done: false };
  });
}

// tampilkan isian merah dari awal goresan sampai posisi terakhir
function paint(st) {
  if (st.i <= 0) { st.el.style.display = 'none'; return; }
  st.el.style.display = '';
  if (st.i >= st.N) st.el.removeAttribute('stroke-dasharray');
  else st.el.setAttribute('stroke-dasharray', `${st.i * st.step} ${st.len + 20}`);
}

function finish(st) { st.i = st.N; st.done = true; paint(st); checkAll(); }
function checkAll() { if (S.length && S.every(s => s.done)) letterSvg.classList.add('done'); }

/* ================= Jari mengikuti jalur huruf ================= */
const dist = (a, b) => Math.hypot(a.x - b.x, a.y - b.y);

function svgPt(e) {
  const pt = letterSvg.createSVGPoint();
  pt.x = e.clientX; pt.y = e.clientY;
  return pt.matrixTransform(letterSvg.getScreenCTM().inverse());
}

// titik terdekat pada jalur, hanya dicari sedikit di depan posisi terakhir (tidak bisa lompat)
function nearest(st, p) {
  const lo = Math.max(0, st.i - 3), hi = Math.min(st.N, st.i + Math.ceil(60 / st.step));
  let best = { d: Infinity, i: st.i };
  for (let k = lo; k <= hi; k++) {
    const d = dist(p, st.pts[k]);
    if (d < best.d) best = { d, i: k };
  }
  return best;
}

let drag = null;

letterSvg.addEventListener('pointerdown', e => {
  e.preventDefault();
  const p = svgPt(e);
  const open = S.filter(s => !s.done);
  if (!open.length) return;

  // goresan yang "kepalanya" (awal / posisi terakhir) dekat dengan jari
  let cands = open.filter(s => dist(p, s.pts[s.i]) < 28);
  if (!cands.length) {                             // longgarkan: ambil kepala terdekat
    const best = open.reduce((a, b) => dist(p, a.pts[a.i]) < dist(p, b.pts[b.i]) ? a : b);
    if (dist(p, best.pts[best.i]) < 45) cands = [best];
  }
  if (!cands.length) return;

  letterSvg.setPointerCapture(e.pointerId);
  drag = { cands, start: p, st: cands.length === 1 ? cands[0] : null };
});

letterSvg.addEventListener('pointermove', e => {
  if (!drag) return;
  const p = svgPt(e);

  // jika ada beberapa kemungkinan goresan (mis. dua kaki huruf A), pilih sesuai arah jari
  if (!drag.st) {
    if (dist(p, drag.start) < 4) return;
    let best = null;
    drag.cands.forEach(st => { const r = nearest(st, p); if (!best || r.d < best.r.d) best = { st, r }; });
    if (!best || best.r.d > 26) return;
    drag.st = best.st;
  }

  const st = drag.st, r = nearest(st, p);
  if (r.d <= 26 && r.i > st.i) {                   // jari cukup dekat jalur & maju → isi merah
    st.i = r.i;
    if (st.i >= st.N - Math.ceil(6 / st.step)) finish(st);   // hampir ujung → langsung penuh
    else paint(st);
  }
});

function endDrag() {
  if (drag && drag.st && !drag.st.done && drag.st.i >= 0.88 * drag.st.N) finish(drag.st);   // sedikit lagi → dilengkapi
  drag = null;
}
letterSvg.addEventListener('pointerup', endDrag);
letterSvg.addEventListener('pointercancel', endDrag);

/* ================= Navigasi ================= */
function go(n) {
  idx = (idx + n + KEYS.length) % KEYS.length;
  drag = null;
  renderLetter();
}

document.getElementById('btnNext').onclick = () => go(1);
document.getElementById('btnPrev').onclick = () => go(-1);
document.getElementById('btnClear').onclick = () => { drag = null; renderLetter(); };   // ulangi huruf ini
document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight') go(1);
  if (e.key === 'ArrowLeft')  go(-1);
});

// Jika dibuka dari halaman operator (?dari=operator), tombol kembali pulang ke halaman operator
(function () {
  var dari = new URLSearchParams(location.search).get('dari');
  var btn = document.getElementById('btnBack');
  if (dari === 'operator') btn.href = '../operator/lihat_huruf.php';
  else if (dari === 'guru') btn.href = '../guru/guru_lihat_huruf.php';
})();

renderLetter();
</script>
</body>
</html>