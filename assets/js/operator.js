/* assets/js/operator.js - kotak unggah file (pratinjau nama/gambar, seret & lepas) */
document.querySelectorAll('.filebox').forEach(function (box) {
  var inp = box.querySelector('input[type=file]'), lab = box.querySelector('.fb-text');
  function tampil(f) {
    if (!f) return;
    lab.textContent = f.name; box.classList.add('has');
    if (box.dataset.type === 'image' && f.type.indexOf('image/') === 0) box.style.backgroundImage = 'url(' + URL.createObjectURL(f) + ')';
  }
  inp.addEventListener('change', function () { tampil(inp.files[0]); });
  box.addEventListener('dragover', function (e) { e.preventDefault(); box.classList.add('drag'); });
  box.addEventListener('dragleave', function () { box.classList.remove('drag'); });
  box.addEventListener('drop', function (e) {
    e.preventDefault(); box.classList.remove('drag');
    if (e.dataTransfer.files.length) { inp.files = e.dataTransfer.files; tampil(inp.files[0]); }
  });
});
