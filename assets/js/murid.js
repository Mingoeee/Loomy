/* assets/js/murid.js - suara untuk anak (ketuk kotak = dibacakan, nada benar/salah) */
function bicara(t) { try { speechSynthesis.cancel(); var u = new SpeechSynthesisUtterance(t); u.lang = 'id-ID'; u.rate = .8; speechSynthesis.speak(u); } catch (e) { } }
function nada(ok) {
  try {
    var c = new (window.AudioContext || window.webkitAudioContext)();
    (ok ? [[660, 0], [880, .15], [1100, .3]] : [[220, 0], [170, .2]]).forEach(function (p) {
      var o = c.createOscillator(), g = c.createGain();
      o.type = ok ? 'triangle' : 'sawtooth'; o.frequency.value = p[0];
      g.gain.setValueAtTime(.15, c.currentTime + p[1]); g.gain.exponentialRampToValueAtTime(.001, c.currentTime + p[1] + .16);
      o.connect(g); g.connect(c.destination); o.start(c.currentTime + p[1]); o.stop(c.currentTime + p[1] + .17);
    });
  } catch (e) { }
}
document.addEventListener('click', function (e) {
  var t = e.target.closest('[data-suara]'); if (t) bicara(t.dataset.suara);
});
var hs = document.querySelector('[data-hasil]');
if (hs) nada(Number(hs.dataset.hasil) >= Number(hs.dataset.kkm));
