/* assets/js/guru.js - pratinjau langsung pengaturan layout */
var lf = document.getElementById('formLayout');
if (lf) lf.addEventListener('change', function () {
  document.documentElement.dataset.size = lf.ukuran.value;
  document.documentElement.dataset.theme = lf.tema.value;
});
