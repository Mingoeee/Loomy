<?php
require_once __DIR__ . '/../config/koneksi.php';
$USER = wajib_role('operator');
$role = 'operator'; $judul = 'Huruf A - Z'; $menu = 'materi';
require __DIR__ . '/../template/header.php';

// Halaman murid dibuka dengan ?dari=operator supaya tombol kembali-nya pulang ke halaman ini
$urlMengenal = url('murid/BelajarHuruf.php?dari=operator');
$urlMenulis  = url('murid/BelajarMenulisHuruf.php?dari=operator');

// Gambar ikon (letakkan di folder murid/gambar/)
$imgMengenal = url('murid/gambar/mengenalhuruf.png');
$imgMenulis  = url('murid/gambar/menulisangka.png');
?>
<style>
  /* Semua isi diletakkan di tengah area konten */
  .pilih-wrap { min-height: 62vh; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 22px; text-align: center; }
  .pilih-huruf { display: grid; grid-template-columns: repeat(2, minmax(0, 300px)); gap: 28px; justify-content: center; }
  .pilih-huruf a.pilih-kartu {
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;
    padding: 26px 20px 22px; border: 1px solid #000; border-radius: 16px;
    background: #ffbb94; color: #2b2b2b; text-decoration: none; font-weight: 700; font-size: 1.4rem;
    transition: transform .15s;
  }
  .pilih-huruf a.pilih-kartu:hover { transform: translateY(-4px); }
  .pilih-huruf img { height: 120px; width: auto; max-width: 100%; object-fit: contain; display: block; }
  @media (max-width: 700px) { .pilih-huruf { grid-template-columns: minmax(0, 300px); } }
</style>

<div class="pilih-wrap">
  <p>Pilih materi huruf yang ingin dilihat:</p>

  <div class="pilih-huruf">
    <a class="pilih-kartu" href="<?= e($urlMengenal) ?>">
      <img src="<?= e($imgMengenal) ?>" alt="">
      Mengenal Huruf
    </a>
    <a class="pilih-kartu" href="<?= e($urlMenulis) ?>">
      <img src="<?= e($imgMenulis) ?>" alt="">
      Menulis Huruf
    </a>
  </div>

  <p><a class="btn btn-main" href="materi.php">&laquo; Kembali</a></p>
</div>
<?php require __DIR__ . '/../template/footer.php'; ?>