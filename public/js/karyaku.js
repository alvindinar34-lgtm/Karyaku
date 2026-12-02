// Muncul perlahan saat di-scroll
var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
  es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
}, { threshold: .12 }) : null;
document.querySelectorAll('.rv').forEach(function (el) { io ? io.observe(el) : el.classList.add('in'); });

// Preview sampul di form upload
var input = document.getElementById('image');
if (input) input.addEventListener('change', function () {
  var f = input.files[0]; if (!f) return;
  var p = document.getElementById('preview'); p.src = URL.createObjectURL(f); p.style.display = 'block';
  document.getElementById('filename').textContent = f.name;
});

// Preview gambar tambahan
var extras = document.getElementById('extras');
if (extras) extras.addEventListener('change', function () {
  var box = document.getElementById('extras-preview'); box.innerHTML = '';
  Array.prototype.slice.call(extras.files, 0, 5).forEach(function (f) {
    var im = document.createElement('img'); im.src = URL.createObjectURL(f); box.appendChild(im);
  });
});
