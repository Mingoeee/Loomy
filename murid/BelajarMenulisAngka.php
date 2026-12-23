<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Belajar Menulis Angka 0-30</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Poppins:wght@600&display=swap" rel="stylesheet">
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
  :root { --pad: 20px; --page-bg: #0f1115; --stage-bg: #e8f6ff; }
  .stage {
    position: relative;
    width: min(calc(100vw - 2 * var(--pad)), calc((100vh - 2 * var(--pad)) * 1.6));
    aspect-ratio: 775 / 484;
    background: var(--stage-bg);   /* kotak biru muda = area belajar */
    overflow: hidden;
  }

  /* ===== Tombol kembali (bulat hijau, kanan atas) ===== */
  .round-btn {
    position: absolute; top: 5.8%; right: 5%;
    width: 8.8%; aspect-ratio: 1;
    border: none; border-radius: 50%;
    background: #1fb455;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: transform .12s; text-decoration: none;
  }
  .round-btn:active { transform: scale(.92); }
  .round-btn svg { width: 56%; height: 56%; }

  /* ===== Panah kiri & kanan ===== */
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
    container-type: size;
  }
  .card > svg.bg { position: absolute; inset: 0; width: 100%; height: 100%; }

  .content {
    position: absolute;
    left: 8%; right: 8%; top: 8cqw; bottom: 4.5cqw;      /* jarak aman dari border */
    display: grid; grid-template-rows: 1fr 12cqw;
    grid-template-columns: minmax(0, 1fr);   /* kolom tidak boleh melebar karena nama panjang */
  }
  #letter { min-height: 0; }
  .word { min-width: 0; }
  .word span { white-space: nowrap; }
  .word {
    display: flex; align-items: flex-start; justify-content: center;
    font-family: 'Poppins', sans-serif; font-weight: 600;
    font-size: 10cqw; line-height: 1; color: #1c2a4f; white-space: nowrap;
  }
  #letter {
    width: 100%; height: 100%; display: block; overflow: visible;
    touch-action: none;            /* layar tidak ikut bergeser saat anak menulis */
    cursor: pointer;
    transform-origin: 50% 50%;
  }
  /* efek "membal" kecil saat angka selesai diisi */
  #letter.done { animation: pop .55s ease; }
  @keyframes pop { 0% { transform: scale(1); } 40% { transform: scale(1.06); } 100% { transform: scale(1); } }
  #btnClear { right: 15.3%; background: #2b52d8; }
</style>
</head>
<body>

<div class="stage">

  <!-- Tombol kembali ke menu Materi Angka -->
  <a class="round-btn" id="btnBack" href="materi.php#angka" aria-label="Kembali ke menu Materi Angka">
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
      <path d="M2 68 Q0 62 6 59 L108 2 Q122 -2 120 12 L88 68 L120 128 Q122 142 108 138 L6 77 Q2 74 2 68Z" fill="#f8c91a"/>
    </svg>
  </button>

  <!-- Kartu -->
  <div class="card">
    <svg class="bg" id="cardBg" viewBox="0 0 730 490" preserveAspectRatio="none"></svg>
    <div class="content">
      <svg id="letter" viewBox="-8 -2 116 140"></svg>
      <div class="word" id="word"><span></span></div>
    </div>
  </div>

  <!-- Panah kanan -->
  <button class="arrow-btn" id="btnNext" aria-label="Berikutnya">
    <svg viewBox="0 0 120 140" style="transform:scaleX(-1)">
      <path d="M2 68 Q0 62 6 59 L108 2 Q122 -2 120 12 L88 68 L120 128 Q122 142 108 138 L6 77 Q2 74 2 68Z" fill="#f8c91a"/>
    </svg>
  </button>
</div>

<script>
/* ================= DATA GORESAN ANGKA 0-9 =================
   Setiap angka = daftar goresan (urut 1, 2, ...).
   d : jalur garis tengah (SVG path) pada kotak 100 x 130 */
const DIGITS = {
  0: [ { d: "M46 12 C12 12 12 118 50 118 C88 118 88 12 56 12" } ],
  1: [ { d: "M28 40 L52 12 V118" } ],
  2: [ { d: "M20 36 C20 8 80 8 80 38 C80 60 40 90 18 118 H84" } ],
  3: [ { d: "M20 28 C25 4 78 6 78 34 C78 56 54 62 40 62 C60 62 84 70 84 92 C84 124 28 126 16 98" } ],
  4: [ { d: "M62 12 L14 88 H90" },
       { d: "M62 12 V118" } ],
  5: [ { d: "M28 12 V60 C55 46 86 62 82 92 C78 124 30 126 16 102" },
       { d: "M28 12 H76" } ],
  6: [ { d: "M74 16 C40 10 16 50 16 86 C16 130 84 130 84 90 C84 52 22 56 17 90" } ],
  7: [ { d: "M18 12 H82 L38 118" } ],
  8: [ { d: "M46 12 C20 12 20 60 50 66 C84 72 84 118 50 118 C16 118 16 72 50 66 C80 60 80 12 56 12" } ],
  9: [ { d: "M82 44 C82 8 18 8 18 44 C18 80 82 80 82 44 C82 90 70 118 36 116" } ],
};
const NUMS = Array.from({ length: 31 }, (_, i) => i);   // 0, 1, 2, ... 30

const SATUAN = ["Nol", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan"];
function namaAngka(n) {
  if (n < 10)  return SATUAN[n];
  if (n === 10) return "Sepuluh";
  if (n === 11) return "Sebelas";
  if (n < 20)  return SATUAN[n - 10] + " Belas";
  if (n < 30)  return "Dua Puluh" + (n % 10 ? " " + SATUAN[n % 10] : "");
  return "Tiga Puluh";
}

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

  const dark = '#2b52d8', inset = 13, r = 14, step = 25;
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

  el('rect', { x: 24, y: 24, width: W - 48, height: H - 48, rx: 4, fill: '#4a73ee' });
  el('rect', { x: 33, y: 33, width: W - 66, height: H - 66, rx: 2, fill: '#dbe8fb' });

  const pink = '#4a6cf2';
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

/* ================= Gambar angka + isian merah otomatis ================= */
const NS = 'http://www.w3.org/2000/svg';
const PEN_COLOR = '#e8141c';          // warna isian: merah
const letterSvg = document.getElementById('letter');
let idx = 0;
let S = [];                           // status tiap goresan angka yang sedang tampil

function mk(name, attrs, parent) {
  const e = document.createElementNS(NS, name);
  for (const k in attrs) e.setAttribute(k, attrs[k]);
  if (parent) parent.appendChild(e);
  return e;
}

// nama angka: otomatis dikecilkan kalau terlalu panjang (mis. "Dua Puluh Sembilan")
function fitWord() {
  const w = document.getElementById('word'), sp = w.firstElementChild;
  w.style.fontSize = '';
  const avail = w.clientWidth, need = sp.getBoundingClientRect().width;
  if (need > avail) w.style.fontSize = `calc(10cqw * ${(avail / need * 0.95).toFixed(3)})`;
}

function renderLetter() {
  const num = NUMS[idx];
  document.getElementById('word').firstElementChild.textContent = namaAngka(num);
  letterSvg.innerHTML = '';
  letterSvg.classList.remove('done');

  // kepala panah di ujung tiap goresan
  const defs = mk('defs', {}, letterSvg);
  const marker = mk('marker', { id: 'ah', markerUnits: 'userSpaceOnUse', markerWidth: 11, markerHeight: 11,
                                refX: 7, refY: 5.5, orient: 'auto' }, defs);
  mk('path', { d: 'M0 0 L11 5.5 L0 11 Z', fill: '#111' }, marker);

  // susun digit berdampingan (angka 10-30 = 2 digit), jarak diukur dari lebar tiap digit
  const GAP = 28;
  const data = [];                       // semua goresan: { d, ox }
  let cursor = null, left = 0, right = 0;
  String(num).split('').forEach((dg, i) => {
    const g = mk('g', {}, letterSvg);
    DIGITS[dg].forEach(s => mk('path', { d: s.d, fill: 'none' }, g));
    const bb = g.getBBox(); g.remove();
    const ox = (cursor === null) ? 0 : cursor + GAP - bb.x;
    if (cursor === null) left = bb.x;
    cursor = ox + bb.x + bb.width; right = cursor;
    DIGITS[dg].forEach(s => data.push({ d: s.d, ox }));
  });
  // bingkai pandang: tinggi tetap (ukuran angka selalu sama), posisi dipusatkan
  const vbW = Math.max(116, right - left + 24), cx = (left + right) / 2;
  letterSvg.setAttribute('viewBox', `${cx - vbW / 2} -2 ${vbW} 140`);

  const base = { fill: 'none', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' };
  const tr = s => ({ transform: `translate(${s.ox} 0)` });

  // 1) garis tepi hitam  2) isi putih  3) garis putus-putus + panah
  data.forEach(s => mk('path', { ...base, ...tr(s), d: s.d, stroke: '#111', 'stroke-width': 17 }, letterSvg));
  data.forEach(s => mk('path', { ...base, ...tr(s), d: s.d, stroke: '#fff', 'stroke-width': 14 }, letterSvg));
  data.forEach(s => mk('path', { fill: 'none', ...tr(s), d: s.d, stroke: '#111', 'stroke-width': 1.4,
                                 'stroke-dasharray': '4 3.2', 'marker-end': 'url(#ah)' }, letterSvg));

  // 4) lapisan merah (isian) per goresan, awalnya tersembunyi
  S = data.map(s => {
    const el = mk('path', { ...base, ...tr(s), d: s.d, stroke: PEN_COLOR, 'stroke-width': 14 }, letterSvg);
    const len = el.getTotalLength();
    const N = Math.max(2, Math.round(len));       // ~1 titik per satuan
    const step = len / N;
    const pts = [];
    for (let i = 0; i <= N; i++) {
      const p = el.getPointAtLength(i * step);
      pts.push({ x: p.x + s.ox, y: p.y });         // koordinat sudah termasuk geseran digit
    }
    el.style.display = 'none';
    return { el, len, N, step, pts, i: 0, done: false };
  });
  fitWord();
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

/* ================= Jari mengikuti jalur angka ================= */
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

  // jika ada beberapa kemungkinan goresan, pilih sesuai arah jari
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
  idx = (idx + n + NUMS.length) % NUMS.length;
  drag = null;
  renderLetter();
}

document.getElementById('btnNext').onclick = () => go(1);
document.getElementById('btnPrev').onclick = () => go(-1);
document.getElementById('btnClear').onclick = () => { drag = null; renderLetter(); };   // ulangi angka ini
document.addEventListener('keydown', e => {
  if (e.key === 'ArrowRight') go(1);
  if (e.key === 'ArrowLeft')  go(-1);
});

// Jika dibuka dari halaman operator (?dari=operator), tombol kembali pulang ke halaman operator
(function () {
  var dari = new URLSearchParams(location.search).get('dari');
  var btn = document.getElementById('btnBack');
  if (dari === 'operator') btn.href = '../operator/lihat_angka.php';
  else if (dari === 'guru') btn.href = '../guru/guru_lihat_angka.php';
})();

renderLetter();
if (document.fonts && document.fonts.ready) document.fonts.ready.then(fitWord);
</script>
</body>
</html>