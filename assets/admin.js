// Preview a chosen image before saving
document.addEventListener('change', function (e) {
  var f = e.target;
  if (f.type !== 'file' || !f.files || !f.files[0]) return;
  var row = f.closest('.img-row'); if (!row) return;
  var img = row.querySelector('img');
  if (!img) { img = document.createElement('img'); var n = row.querySelector('.noimg'); if (n) n.replaceWith(img); else row.prepend(img); }
  img.src = URL.createObjectURL(f.files[0]);
});
