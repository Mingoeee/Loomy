<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loomy</title>

  <!-- Font dari Google Fonts (butuh internet; kalau offline otomatis pakai font cadangan) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@800&family=Pixelify+Sans:wght@500&display=swap" rel="stylesheet">

  <style>
    /* =====================================================
       1. PENGATURAN DASAR
       ===================================================== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: #0d0f14;          /* warna gelap di luar area game */
      min-height: 100vh;
      display: flex;
      justify-content: center;      /* taruh area game di tengah */
      align-items: center;
    }

    /* =====================================================
       2. AREA GAME
       Rasio 1193 x 745 sama persis dengan desain di Canva.
       container-type dipakai supaya ukuran huruf bisa pakai
       satuan "cqw" (1cqw = 1% dari lebar area game), jadi
       semua ikut mengecil/membesar mengikuti layar.
       ===================================================== */
    .game {
      position: relative;
      width: min(96vw, 1193px, 96vh * 1.601);
      aspect-ratio: 1193 / 745;
      overflow: hidden;
      container-type: inline-size;

      /* gambar taman bermain (anak-anak jungkat-jungkit dll) */
      background: url("background.png") center / 100% 100% no-repeat;
    }

    /* setiap "layar" menutupi seluruh area game */
    .screen {
      position: absolute;
      inset: 0;
    }

    .hidden {
      display: none !important;
    }

    /* =====================================================
       3. JUDUL "LOOMY"
       Judul dan wajahnya digambar sebagai SVG (lihat di HTML).
       Bentuk hurufnya diambil dari desain Canva, jadi sama persis
       dan ukurannya otomatis mengikuti ukuran area game.
       ===================================================== */
    .judul {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;   /* supaya klik tembus ke tombol di bawahnya */
    }

    /* =====================================================
       4. TOMBOL START
       Gaya "pixel": kotak abu-abu, border hitam tebal,
       sisi atas-kiri terang dan bawah-kanan gelap.
       ===================================================== */
    .btn-start {
      position: absolute;
      /* ukuran kecil supaya tidak menutupi kepala anak-anak */
      left: 40.05%;
      top: 46.5%;
      width: 15.5%;
      height: 7.5%;

      background: #bdbdbd;
      border: 0.4cqw solid #000;
      /* inset = bayangan di dalam kotak -> efek timbul */
      box-shadow:
        inset 0.28cqw 0.28cqw 0 #ffffff,
        inset -0.28cqw -0.28cqw 0 #8c8c8c;

      font-family: "Pixelify Sans", "Courier New", monospace;
      font-size: 2.4cqw;
      color: #000;
      cursor: pointer;
    }

    .btn-start:hover  { background: #cdcdcd; }

    /* saat ditekan, efek timbulnya dibalik jadi "masuk" */
    .btn-start:active {
      box-shadow:
        inset -0.28cqw -0.28cqw 0 #ffffff,
        inset 0.28cqw 0.28cqw 0 #8c8c8c;
    }

    /* =====================================================
       6. LAYAR MENU (contoh layar kedua)
       ===================================================== */
    #screen-menu {
      background: rgba(255, 255, 255, 0.6);
      text-align: center;
      font-family: "Baloo 2", "Trebuchet MS", sans-serif;
    }

    .judul-menu {
      margin-top: 14cqw;
      font-size: 5cqw;
      color: #6f8fe6;
    }

    .isi-menu {
      margin-top: 1.5cqw;
      font-size: 2cqw;
      color: #333;
    }

    .btn-kembali {
      left: 40.05%;
      top: 47%;     /* tepat di bawah tulisan menu; makin kecil angkanya, makin dekat ke atas */
    }

    /* =====================================================
       EFEK TAMBAHAN (hiasan di atas background)
       Semua efek ada di dalam <div class="efek"> di HTML.
       Mau dimatikan? Hapus saja <div class="efek"> itu.
       ===================================================== */
    .efek {
      position: absolute;
      inset: 0;
      overflow: hidden;
      pointer-events: none;      /* klik tembus ke tombol */
    }

    /* ---- cahaya matahari lembut di pojok kanan atas ---- */
    .cahaya {
      position: absolute;
      right: -6%;
      top: -12%;
      width: 42%;
      aspect-ratio: 1;
      background: radial-gradient(circle, rgba(255, 246, 196, 0.85) 0%, rgba(255, 246, 196, 0) 65%);
      animation: cahaya-napas 6s ease-in-out infinite;
    }
    @keyframes cahaya-napas {
      0%, 100% { opacity: 0.6; transform: scale(1); }
      50%      { opacity: 1;   transform: scale(1.08); }
    }

    /* ---- awan berjalan pelan ----
       Ukuran awan diatur lewat font-size (1em = satuan ukuran awan). */
    .awan {
      position: absolute;
      left: 0;
      width: 3.2em;
      height: 1em;
      background: #fff;
      border-radius: 1em;
      opacity: 0.9;
      filter: drop-shadow(0 0.08em 0 #cfe8f3);
      animation: awan-jalan linear infinite;
    }
    .awan::before,
    .awan::after {
      content: "";
      position: absolute;
      background: #fff;
      border-radius: 50%;
    }
    .awan::before { width: 1.5em; height: 1.5em; left: 0.5em; top: -0.75em; }
    .awan::after  { width: 1.9em; height: 1.9em; left: 1.4em; top: -1.05em; }

    .awan-1 { font-size: 3.6cqw; top: 9%;  animation-duration: 90s; animation-delay: -30s; }
    .awan-2 { font-size: 2.6cqw; top: 22%; animation-duration: 70s; animation-delay: -55s; }
    .awan-3 { font-size: 3cqw;   top: 3%;  animation-duration: 110s; animation-delay: -80s; }

    @keyframes awan-jalan {
      from { left: -20%; }
      to   { left: 105%; }
    }

    /* ---- kupu-kupu terbang melintas ---- */
    .kupu {
      position: absolute;
      left: 0;
      width: 4cqw;
      animation: kupu-terbang linear infinite;
    }
    .kupu-1 { top: 72%; animation-duration: 24s; animation-delay: -6s; }
    .kupu-2 { top: 60%; width: 3.2cqw; animation-duration: 32s; animation-delay: -18s; }

    @keyframes kupu-terbang {
      0%   { transform: translate(-6cqw, 0);      opacity: 0; }
      4%   { opacity: 1; }
      20%  { transform: translate(18cqw, -3cqw); }
      40%  { transform: translate(40cqw, 1.5cqw); }
      60%  { transform: translate(62cqw, -4cqw); }
      80%  { transform: translate(84cqw, 0); }
      96%  { opacity: 1; }
      100% { transform: translate(106cqw, -2cqw); opacity: 0; }
    }

    /* sayap mengepak: dikecilkan lebarnya bolak-balik */
    .sayap-kiri,
    .sayap-kanan {
      transform-box: fill-box;
      animation: kepak 0.28s ease-in-out infinite alternate;
    }
    .sayap-kiri  { transform-origin: right center; }
    .sayap-kanan { transform-origin: left center; }
    @keyframes kepak {
      from { transform: scaleX(1); }
      to   { transform: scaleX(0.25); }
    }

    /* ---- kilau bintang kecil di sekitar judul ---- */
    .kilau {
      position: absolute;
      width: 1.9cqw;
      aspect-ratio: 1;
      background: #ffcf3f;
      clip-path: polygon(50% 0, 60% 40%, 100% 50%, 60% 60%, 50% 100%, 40% 60%, 0 50%, 40% 40%);
      opacity: 0;
      animation: kilau-kedip 2.6s ease-in-out infinite;
    }
    @keyframes kilau-kedip {
      0%, 100% { opacity: 0; transform: scale(0.3) rotate(0deg); }
      50%      { opacity: 1; transform: scale(1)   rotate(45deg); }
    }
    .k1 { left: 44%; top: 12%; animation-delay: 0s; }
    .k2 { left: 57%; top: 5%;  animation-delay: 0.7s; }
    .k3 { left: 69%; top: 6%;  animation-delay: 1.4s; }
    .k4 { left: 81%; top: 10%; animation-delay: 0.3s; }
    .k5 { left: 83%; top: 26%; animation-delay: 1.9s; }
    .k6 { left: 47%; top: 30%; animation-delay: 1.1s; }

    /* ---- pinggiran gelap tipis supaya gambar terasa lebih "dalam" ---- */
    .vinyet {
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0) 62%, rgba(20, 60, 110, 0.22) 100%);
    }

    /* ---- judul bergoyang pelan ---- */
    .judul {
      transform-origin: 63% 20%;
      animation: judul-goyang 5s ease-in-out infinite;
    }
    @keyframes judul-goyang {
      0%, 100% { transform: rotate(-0.8deg) translateY(0); }
      50%      { transform: rotate(0.8deg)  translateY(-0.6cqw); }
    }

    /* ---- mata Loomy berkedip ---- */
    .mata {
      transform-box: fill-box;
      transform-origin: center;
      animation: kedip 5s infinite;
    }
    @keyframes kedip {
      0%, 92%, 100% { transform: scaleY(1); }
      95%           { transform: scaleY(0.08); }
    }

    /* ---- tombol Start berdenyut pelan ---- */
    .btn-start {
      animation: denyut 2.2s ease-in-out infinite;
    }
    .btn-start:hover { animation-play-state: paused; }
    @keyframes denyut {
      0%, 100% { transform: scale(1); }
      50%      { transform: scale(1.04); }
    }

    /* ---- kalau pengguna mematikan animasi di perangkatnya, ikuti ---- */
    /* Awan bergerak sangat pelan jadi tetap dijalankan.
       Efek yang cepat/berkedip dimatikan. */
    @media (prefers-reduced-motion: reduce) {
      .cahaya, .kupu, .sayap-kiri, .sayap-kanan, .kilau,
      .judul, .mata, .btn-start { animation: none !important; }
    }

    /* =====================================================
       7. TOMBOL LOGIN ADMIN / GURU (pojok kiri atas)
       Hanya ikon. Saat diklik, pindah ke halaman login
       (halaman login dibuat terpisah nanti).
       ===================================================== */
    .btn-login {
      position: absolute;
      left: 1.6%;
      top: 2.6%;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 0.7cqw;

      background: #bdbdbd;
      border: 0.35cqw solid #000;
      box-shadow:
        inset 0.25cqw 0.25cqw 0 #ffffff,
        inset -0.25cqw -0.25cqw 0 #8c8c8c;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-login:hover { background: #cdcdcd; }
    .btn-login svg   { width: 2.6cqw; height: 2.6cqw; display: block; }
  </style>
</head>

<body>

  <div class="game">
    <!-- ===== EFEK TAMBAHAN: awan, matahari, kupu-kupu, kilau ===== -->
    <div class="efek" aria-hidden="true">
      <div class="cahaya"></div>

      <div class="awan awan-1"></div>
      <div class="awan awan-2"></div>
      <div class="awan awan-3"></div>

      <svg class="kupu kupu-1" viewBox="0 0 40 30" xmlns="http://www.w3.org/2000/svg">
        <path class="sayap-kiri"  d="M20 15 C12 2, 1 4, 3 14 C4 22, 12 26, 20 15Z" fill="#ffa63d"/>
        <path class="sayap-kanan" d="M20 15 C28 2, 39 4, 37 14 C36 22, 28 26, 20 15Z" fill="#ffa63d"/>
        <circle cx="9"  cy="12" r="2" fill="#fff" opacity="0.8"/>
        <circle cx="31" cy="12" r="2" fill="#fff" opacity="0.8"/>
        <ellipse cx="20" cy="15" rx="1.4" ry="6" fill="#3a2a22"/>
        <path d="M19.5 9 Q17 4 14.5 3 M20.5 9 Q23 4 25.5 3" stroke="#3a2a22" stroke-width="0.8" fill="none" stroke-linecap="round"/>
      </svg>

      <svg class="kupu kupu-2" viewBox="0 0 40 30" xmlns="http://www.w3.org/2000/svg">
        <path class="sayap-kiri"  d="M20 15 C12 2, 1 4, 3 14 C4 22, 12 26, 20 15Z" fill="#8f9bff"/>
        <path class="sayap-kanan" d="M20 15 C28 2, 39 4, 37 14 C36 22, 28 26, 20 15Z" fill="#8f9bff"/>
        <circle cx="9"  cy="12" r="2" fill="#fff" opacity="0.8"/>
        <circle cx="31" cy="12" r="2" fill="#fff" opacity="0.8"/>
        <ellipse cx="20" cy="15" rx="1.4" ry="6" fill="#3a2a22"/>
        <path d="M19.5 9 Q17 4 14.5 3 M20.5 9 Q23 4 25.5 3" stroke="#3a2a22" stroke-width="0.8" fill="none" stroke-linecap="round"/>
      </svg>

      <i class="kilau k1"></i>
      <i class="kilau k2"></i>
      <i class="kilau k3"></i>
      <i class="kilau k4"></i>
      <i class="kilau k5"></i>
      <i class="kilau k6"></i>

      <div class="vinyet"></div>
    </div>


    <!-- ================= LAYAR AWAL ================= -->
    <section class="screen" id="screen-start">

      <!-- ===== JUDUL LOOMY (SVG) =====
           viewBox 1193 x 745 = ukuran desain, jadi semua angka koordinat
           di bawah ini sama dengan posisi piksel di desain Canva. -->
      <svg class="judul" viewBox="0 0 1193 745" xmlns="http://www.w3.org/2000/svg" role="gambar" aria-label="Loomy">
        <defs>
          <!-- bentuk kelima huruf L-O-O-M-Y, dibuat sekali lalu dipakai 3x -->
          <g id="huruf-loomy" fill-rule="evenodd">
        <path d="M548.5,117.8 L548.5,119.2 L550.8,123.8 L551.0,125.5 L552.8,128.8 L553.0,130.5 L554.8,133.8 L555.0,135.5 L557.8,140.8 L558.0,142.5 L559.8,145.8 L560.0,147.2 L561.5,149.2 L563.8,153.8 L564.0,155.5 L566.8,160.8 L567.0,162.5 L569.8,167.8 L570.0,169.5 L573.8,176.8 L574.0,178.5 L577.8,185.8 L580.0,193.5 L584.8,202.8 L586.0,207.5 L588.8,212.8 L589.0,214.5 L591.0,218.2 L591.8,218.8 L593.5,218.2 L599.8,215.0 L601.5,214.8 L610.8,210.0 L612.5,209.8 L617.8,207.0 L619.5,206.8 L624.8,204.0 L626.5,203.8 L628.2,202.8 L629.0,201.2 L628.8,199.2 L628.0,198.0 L627.8,196.2 L626.0,193.0 L625.8,189.5 L624.2,188.0 L622.2,188.0 L621.0,188.8 L619.2,189.0 L616.0,190.8 L614.2,191.0 L609.0,193.8 L607.2,194.0 L606.0,194.8 L602.5,195.0 L600.8,196.8 L600.0,196.8 L599.0,196.0 L597.0,192.0 L596.8,190.2 L593.0,183.0 L592.8,181.2 L589.0,174.0 L588.8,172.2 L586.0,167.0 L585.8,165.2 L582.0,158.0 L581.8,156.2 L579.0,151.0 L578.8,149.2 L576.0,144.0 L575.8,142.2 L573.0,137.0 L572.8,135.2 L571.0,132.0 L570.8,130.2 L568.0,125.0 L567.8,123.2 L564.0,115.0 L563.8,112.5 L563.0,112.0 L561.2,112.0 L558.0,113.8 L556.2,114.0 L553.0,115.8 L551.2,116.0Z"/>   <!-- huruf L -->
        <path d="M647.2,81.8 L645.0,82.8 L642.2,82.8 L640.0,83.8 L638.2,84.0 L637.0,84.8 L635.2,85.0 L629.2,88.0 L626.5,90.5 L624.0,92.0 L619.0,98.2 L618.0,100.2 L617.8,102.0 L616.0,105.2 L615.8,108.0 L615.0,109.2 L614.8,112.0 L613.8,114.2 L613.8,119.0 L612.8,121.2 L612.8,130.5 L613.8,132.8 L613.8,139.5 L614.8,141.8 L614.8,144.5 L615.8,146.8 L616.0,150.5 L616.8,151.8 L618.0,156.5 L619.8,159.8 L620.0,161.5 L623.0,167.5 L624.5,169.2 L627.0,173.5 L630.5,177.2 L632.0,179.8 L634.5,181.2 L639.0,185.5 L640.2,186.0 L642.0,186.0 L644.0,187.5 L646.0,188.0 L649.2,189.8 L652.0,190.0 L654.2,191.0 L665.5,191.0 L667.8,190.0 L670.5,189.8 L678.5,185.8 L685.8,178.5 L686.2,177.2 L687.8,175.5 L691.8,167.5 L692.0,165.8 L692.8,164.5 L693.0,162.8 L694.0,160.5 L694.0,157.8 L695.0,155.5 L695.0,135.2 L694.0,133.0 L694.0,129.2 L693.0,127.0 L692.8,124.2 L692.0,123.0 L690.8,118.2 L689.0,115.0 L688.8,113.2 L686.8,109.2 L685.2,107.5 L683.8,104.2 L682.2,102.5 L681.8,101.2 L679.2,98.5 L677.8,96.0 L675.2,93.5 L674.8,91.5 L668.5,87.0 L662.5,84.0 L660.8,83.8 L658.5,82.8 L656.8,82.8 L654.5,81.8Z M646.8,98.0 L654.0,98.0 L655.2,98.8 L657.0,99.0 L659.5,100.2 L661.5,102.2 L662.0,103.2 L665.5,106.2 L666.0,107.5 L668.5,110.2 L669.0,111.5 L670.5,113.2 L675.8,123.8 L676.0,125.5 L677.8,129.8 L677.8,132.5 L678.8,134.8 L678.8,139.5 L679.8,141.8 L679.8,148.0 L678.8,150.2 L678.8,155.0 L678.0,156.2 L677.8,159.0 L677.0,160.2 L676.8,162.0 L674.5,166.5 L673.0,168.2 L672.5,169.5 L669.5,172.5 L665.0,174.8 L654.8,174.8 L649.5,172.0 L647.2,171.5 L640.2,164.5 L639.8,163.2 L636.2,158.5 L635.0,156.0 L634.8,154.2 L633.0,151.0 L632.8,149.2 L632.0,148.0 L631.8,145.2 L631.0,144.0 L630.8,141.2 L630.0,140.0 L630.0,135.2 L629.0,133.0 L629.0,119.8 L630.0,117.5 L630.0,114.8 L630.8,113.5 L631.0,110.8 L633.2,106.2 L638.2,101.2 L640.8,100.0 L642.5,99.8Z"/>   <!-- huruf O -->
        <path d="M741.2,68.0 L739.0,68.8 L733.2,68.8 L731.0,69.8 L729.2,69.8 L727.0,70.8 L725.2,71.0 L718.2,75.0 L713.0,80.0 L710.0,84.2 L705.0,94.2 L704.8,96.0 L703.8,98.2 L703.8,100.0 L702.8,102.2 L702.8,104.0 L701.8,106.2 L701.8,109.0 L700.8,111.2 L700.8,117.0 L699.8,119.2 L699.8,131.5 L700.8,133.8 L700.8,138.5 L701.8,140.8 L701.8,142.5 L702.8,144.8 L702.8,146.5 L703.8,148.8 L704.0,150.5 L709.0,160.5 L711.5,163.2 L713.0,165.8 L720.0,172.5 L722.0,173.0 L727.2,175.8 L729.0,176.0 L730.2,176.8 L732.0,177.0 L734.2,178.0 L746.5,178.0 L748.8,177.0 L751.5,176.8 L757.5,173.8 L760.2,171.2 L762.8,169.8 L765.8,166.8 L767.2,164.2 L769.8,161.5 L775.8,149.5 L776.0,147.8 L777.8,143.5 L778.0,140.8 L779.0,138.5 L779.0,134.8 L780.0,132.5 L780.0,113.2 L779.0,111.0 L779.0,107.2 L778.0,105.0 L777.8,103.2 L777.0,102.0 L777.0,100.2 L776.0,98.0 L775.8,96.2 L773.0,91.0 L772.8,89.5 L771.2,87.5 L769.8,84.2 L767.2,81.5 L766.8,80.2 L764.2,77.5 L763.8,76.2 L762.5,75.0 L761.2,74.5 L756.8,71.2 L754.8,70.8 L753.5,70.0 L750.8,69.8 L748.5,68.8 L742.8,68.8Z M736.8,84.0 L745.0,84.0 L746.2,84.8 L748.0,85.0 L750.5,86.2 L752.5,88.2 L754.0,90.8 L756.5,93.2 L760.8,101.8 L761.0,103.5 L762.8,107.8 L762.8,110.5 L763.8,112.8 L763.8,119.5 L764.8,121.8 L764.8,124.0 L763.8,126.2 L763.8,133.0 L762.8,135.2 L762.8,138.0 L762.0,139.2 L760.8,144.0 L757.5,150.5 L756.0,152.2 L755.5,153.5 L748.5,160.5 L746.0,161.8 L744.2,161.8 L742.0,162.8 L739.8,162.8 L738.5,162.0 L735.8,161.8 L727.2,157.5 L725.2,155.5 L724.8,154.2 L721.2,149.5 L719.0,145.0 L718.8,143.2 L718.0,142.0 L717.8,139.2 L717.0,138.0 L717.0,135.2 L716.0,133.0 L716.0,116.8 L717.0,114.5 L717.0,110.8 L717.8,109.5 L718.0,106.8 L719.0,104.5 L719.0,102.8 L720.8,99.5 L721.0,97.8 L723.2,93.2 L724.8,91.5 L725.2,90.2 L728.2,87.2 L732.8,85.0 L734.5,85.0Z"/>   <!-- huruf O -->
        <path d="M806.5,76.0 L805.0,79.2 L804.8,81.0 L803.0,85.2 L802.8,88.0 L802.0,89.2 L801.8,91.0 L800.0,95.2 L799.8,98.0 L799.0,99.2 L798.8,101.0 L797.8,103.2 L797.8,105.0 L796.0,109.2 L795.8,112.0 L794.8,114.2 L794.8,116.0 L793.0,120.2 L792.8,123.0 L792.0,124.2 L791.8,127.0 L790.8,129.2 L790.8,131.0 L789.0,135.2 L788.8,138.0 L787.8,140.2 L787.8,142.0 L786.0,146.2 L785.8,149.0 L784.8,151.2 L784.8,153.0 L784.0,154.2 L783.8,156.0 L782.0,160.2 L781.8,163.0 L781.0,164.2 L780.8,166.0 L780.0,167.2 L779.0,171.0 L779.5,171.8 L781.2,172.8 L785.0,173.0 L786.2,173.8 L788.0,174.0 L792.5,175.8 L793.2,175.8 L794.5,174.8 L795.0,172.8 L795.8,171.5 L796.0,169.8 L796.8,168.5 L797.0,165.8 L798.8,161.5 L799.0,158.8 L800.8,154.5 L801.0,151.8 L802.8,147.5 L803.0,144.8 L803.8,143.5 L804.0,140.8 L805.8,136.5 L806.0,133.8 L807.0,131.5 L807.0,130.0 L808.0,129.0 L808.8,129.0 L809.8,130.0 L809.8,139.5 L810.8,141.8 L810.8,150.5 L811.8,152.8 L811.8,160.5 L812.2,161.8 L814.2,163.0 L820.0,163.0 L822.2,164.0 L825.0,164.0 L826.5,164.8 L827.5,164.5 L829.8,160.5 L830.0,158.8 L840.8,137.5 L841.0,135.8 L847.0,123.8 L848.0,123.0 L848.8,123.0 L849.8,124.0 L849.8,126.0 L848.8,128.2 L848.8,132.0 L848.0,133.2 L847.5,135.2 L847.8,143.0 L846.8,145.2 L846.8,155.0 L845.8,157.2 L845.8,169.0 L844.8,171.2 L844.8,184.0 L843.8,186.2 L843.8,190.2 L844.0,191.2 L845.5,192.2 L853.0,192.0 L855.2,193.0 L859.2,192.8 L860.0,191.2 L860.0,181.8 L861.0,179.5 L861.0,166.8 L862.0,164.5 L862.0,153.8 L863.0,151.5 L863.0,141.8 L864.0,139.5 L864.0,130.8 L865.0,128.5 L865.0,119.8 L866.0,117.5 L866.0,109.8 L867.0,107.5 L867.0,99.8 L868.0,97.5 L868.0,89.8 L869.0,87.5 L869.2,83.5 L868.8,82.8 L865.5,81.0 L863.8,80.8 L862.5,80.0 L860.8,79.8 L856.5,78.0 L854.5,78.0 L852.0,81.2 L850.5,84.5 L847.0,89.2 L844.5,94.5 L843.0,96.2 L831.8,119.0 L829.0,120.5 L828.8,126.0 L827.8,128.0 L826.8,128.8 L826.0,128.8 L825.0,127.8 L825.0,120.2 L824.0,118.0 L824.0,106.2 L823.0,104.0 L823.0,91.2 L822.0,89.0 L822.0,81.0 L823.2,79.0 L822.2,78.0 L819.8,77.8 L817.5,76.8 L812.8,76.8 L810.5,75.8Z"/>   <!-- huruf M -->
        <path d="M907.2,96.0 L906.2,96.2 L905.2,97.8 L896.0,116.2 L895.8,118.0 L892.0,126.2 L891.8,129.0 L891.0,130.2 L890.8,133.0 L889.8,135.2 L889.8,139.0 L888.8,141.2 L888.8,148.5 L889.8,150.8 L889.8,154.5 L890.8,156.8 L891.0,158.5 L894.0,164.5 L899.0,169.8 L900.5,170.8 L907.2,173.0 L910.0,173.0 L912.2,174.0 L914.8,174.0 L915.8,175.0 L915.8,177.0 L911.5,185.5 L910.0,187.2 L908.5,190.5 L907.0,192.2 L906.5,193.5 L903.5,196.5 L901.0,197.8 L896.8,197.8 L891.2,195.5 L888.2,192.5 L887.0,190.0 L887.0,188.8 L888.2,187.0 L888.2,185.8 L883.5,183.0 L881.8,182.8 L876.0,179.8 L873.8,179.5 L873.0,180.5 L871.8,184.2 L871.5,190.5 L872.0,195.5 L874.0,200.5 L876.5,203.2 L877.0,204.5 L878.0,205.8 L880.5,207.2 L883.0,209.8 L884.5,210.8 L886.2,211.2 L887.2,212.2 L890.0,212.0 L891.2,212.8 L893.0,213.0 L895.2,214.0 L902.5,214.0 L909.2,211.8 L913.8,208.8 L919.8,202.5 L920.2,201.2 L923.8,196.5 L937.8,168.5 L938.0,166.8 L949.8,143.5 L950.0,141.8 L956.8,128.5 L957.0,126.8 L959.8,121.2 L959.2,120.0 L951.5,116.0 L949.8,115.8 L947.2,114.5 L945.8,114.5 L944.8,115.8 L941.0,123.2 L940.8,125.0 L931.5,143.5 L930.0,145.2 L929.5,146.5 L921.5,154.5 L920.2,155.0 L918.5,156.5 L916.2,157.0 L915.0,157.8 L910.8,157.8 L908.2,156.5 L907.2,155.5 L905.0,150.0 L905.0,139.8 L905.8,138.5 L906.0,135.8 L907.0,133.5 L907.0,131.8 L908.8,128.5 L909.0,126.8 L912.8,119.5 L913.0,117.8 L920.8,102.8 L919.0,101.2 L916.8,100.8Z"/>   <!-- huruf Y -->
          </g>
        </defs>

        <!-- 3 lapisan: bayangan abu-biru, bayangan ungu, lalu isi huruf -->
        <use href="#huruf-loomy" x="4"   y="4"   fill="#a8b5e3"/>
        <use href="#huruf-loomy" x="2.2" y="2.2" fill="#5a52c0"/>
        <use href="#huruf-loomy" fill="#d97538"/>

        <!-- wajah di dalam huruf O pertama -->
        <g id="wajah">
          <!-- mata kiri (dibungkus <g class="mata"> supaya bisa berkedip) -->
          <g class="mata">
            <circle cx="642.5" cy="133.8" r="4.8" fill="#0f0f12"/>
            <circle cx="643.8" cy="132.1" r="1.5" fill="#fff"/>
            <circle cx="641.4" cy="134.8" r="0.6" fill="#fff" opacity="0.5"/>
          </g>
          <!-- mata kanan -->
          <g class="mata">
            <circle cx="666.2" cy="128.3" r="5"   fill="#0f0f12"/>
            <circle cx="664.5" cy="127.2" r="1.6" fill="#fff"/>
            <circle cx="667.6" cy="127.6" r="0.6" fill="#fff"/>
          </g>
          <!-- mulut kecil bergelombang -->
          <path d="M651.8,137.3 Q653.6,139.8 655.8,137.4 T660.4,136.2"
                fill="none" stroke="#0f0f12" stroke-width="1" stroke-linecap="round"/>
        </g>
      </svg>

      <button class="btn-start" id="btn-start">Start</button>

      <!-- tombol login admin/guru di pojok kiri atas (hanya ikon).
           Ganti "login.html" dengan nama halaman login kamu nanti. -->
      <a class="btn-login" href="auth/login.php" aria-label="Login admin atau guru" title="Login admin / guru">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <circle cx="12" cy="8" r="4.2" fill="#000"/>
          <path d="M3.5 21c0-4.7 3.8-7.5 8.5-7.5s8.5 2.8 8.5 7.5z" fill="#000"/>
        </svg>
      </a>
    </section>

    <!-- ================= LAYAR MENU ================= -->
    <section class="screen hidden" id="screen-menu">
      <h2 class="judul-menu">Pilih Permainan</h2>
      <p class="isi-menu">Di sini nanti isi menu belajar (huruf, angka, warna, dll)</p>
      <button class="btn-start btn-kembali" id="btn-kembali">Kembali</button>
    </section>

  </div>

  <script>
    // ambil elemen-elemen yang akan dikontrol
    var layarStart = document.getElementById("screen-start");
    var layarMenu  = document.getElementById("screen-menu");

    // klik Start -> sembunyikan layar awal, tampilkan layar menu
    document.getElementById("btn-start").onclick = function () {
      layarStart.classList.add("hidden");
      layarMenu.classList.remove("hidden");
    };

    // klik Kembali -> kebalikannya
    document.getElementById("btn-kembali").onclick = function () {
      layarMenu.classList.add("hidden");
      layarStart.classList.remove("hidden");
    };
  </script>

</body>
</html>
