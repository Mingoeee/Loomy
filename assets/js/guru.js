/* assets/js/guru.js - pratinjau langsung pengaturan layout */
var lf = document.getElementById('formLayout');
if (lf) lf.addEventListener('change', function () {
  document.documentElement.dataset.size = lf.ukuran.value;
  document.documentElement.dataset.theme = lf.tema.value;
});

/* halaman koreksi: tombol "pakai nilai otomatis" dan "buat saran catatan" */
document.addEventListener('click', function (e) {
  var b = e.target.closest('[data-isi],[data-saran]'); if (!b) return;
  if (b.dataset.isi) { var n = document.getElementById(b.dataset.isi); if (n) { n.value = b.dataset.nilai; n.focus(); } }
  if (b.dataset.saran) {
    var c = document.getElementById('catatan');
    if (c && (c.value.trim() === '' || confirm('Ganti isi catatan dengan saran otomatis?'))) { c.value = b.dataset.saran; c.focus(); }
  }
});