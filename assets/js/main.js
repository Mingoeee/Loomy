/* assets/js/main.js - perilaku umum (semua peran) */

/* popup konfirmasi di tengah layar (pengganti confirm() bawaan browser "localhost says") */
function konfirmasi(pesan, ya) {
  var pemicu = document.activeElement;
  var o = document.createElement('div');
  o.className = 'modal';
  o.innerHTML = '<div class="modal-box konfirm" role="alertdialog" aria-modal="true" aria-labelledby="kfJ" aria-describedby="kfP">' +
    '<div class="kf-ic" aria-hidden="true">!</div><h3 id="kfJ">Konfirmasi Hapus</h3><p id="kfP"></p>' +
    '<div class="modal-act"><button type="button" class="btn btn-main" data-x>Batal</button><button type="button" class="btn btn-bad" data-ya>Ya, Hapus</button></div></div>';
  o.querySelector('#kfP').textContent = pesan;
  document.body.appendChild(o);
  var batal = o.querySelector('[data-x]'), oke = o.querySelector('[data-ya]');
  function tutup() { o.remove(); document.removeEventListener('keydown', tombol); if (pemicu && pemicu.focus) pemicu.focus(); }
  function tombol(e) {
    if (e.key === 'Escape') tutup();
    if (e.key === 'Tab') { e.preventDefault(); (document.activeElement === batal ? oke : batal).focus(); }
  }
  document.addEventListener('keydown', tombol);
  batal.onclick = tutup;
  oke.onclick = function () { o.remove(); document.removeEventListener('keydown', tombol); ya(); };
  o.addEventListener('click', function (e) { if (e.target === o) tutup(); });
  batal.focus();
}
document.addEventListener('submit', function (e) {
  var f = e.target;
  if (f.dataset && f.dataset.confirm) {
    e.preventDefault();
    konfirmasi(f.dataset.confirm, function () { f.submit(); });   // submit() tidak memicu event ini lagi
  }
});

/* ikon mata: tampilkan / sembunyikan password */
document.addEventListener('click', function (e) {
  var b = e.target.closest('.pw-eye'); if (!b) return;
  var inp = document.getElementById(b.dataset.target); if (!inp) return;
  var lihat = inp.type === 'password';
  inp.type = lihat ? 'text' : 'password';
  b.setAttribute('aria-pressed', lihat ? 'true' : 'false');
  b.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
});

document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
  el.addEventListener('change', function () { el.form.submit(); });
});
var fl = document.querySelector('.flash');
if (fl) setTimeout(function () { fl.style.transition = 'opacity .4s'; fl.style.opacity = '0'; setTimeout(function () { fl.remove(); }, 400); }, 5000);
