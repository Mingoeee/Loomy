/* assets/js/cetak.js - tombol pada halaman cetak */
var bc = document.getElementById('btnCetak'), bt = document.getElementById('btnTutup');
if (bc) bc.onclick = function () { window.print(); };
if (bt) bt.onclick = function () { window.close(); };
