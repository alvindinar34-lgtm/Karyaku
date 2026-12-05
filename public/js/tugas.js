// Form tugas guru: kriteria penilaian dinamis + rekomendasi per kategori
(function () {
  var root = document.getElementById('crit'); if (!root) return;
  var rubrics = JSON.parse(root.dataset.rubrics), init = JSON.parse(root.dataset.init || '[]'), isEdit = root.dataset.edit === '1';
  var rows = document.getElementById('crit-rows'), total = document.getElementById('crit-total');
  var sel = document.getElementById('category_id'), newCat = document.getElementById('kategori_baru'), n = 0;

  function sum() {
    var t = 0; rows.querySelectorAll('.w').forEach(function (i) { t += parseInt(i.value) || 0; });
    total.textContent = 'Total bobot: ' + t + '%'; total.classList.toggle('bad', t !== 100);
  }
  function add(name, weight) {
    var d = document.createElement('div'); d.className = 'crit-row'; var i = n++;
    d.innerHTML = '<input name="criteria[' + i + '][name]" placeholder="Nama kriteria" required>' +
      '<input class="w" type="number" min="1" max="100" name="criteria[' + i + '][weight]" placeholder="Bobot %" required>' +
      '<button type="button" class="icon-btn danger" title="Hapus" style="width:36px;height:36px">&times;</button>';
    d.children[0].value = name || ''; d.children[1].value = weight || '';
    d.children[1].addEventListener('input', sum);
    d.children[2].addEventListener('click', function () { d.remove(); sum(); });
    rows.appendChild(d);
  }
  function render(list) { rows.innerHTML = ''; list.forEach(function (c) { add(c.name, c.weight); }); sum(); }
  function recommend() { render(rubrics[sel.value] || rubrics['default']); }

  sel.addEventListener('change', function () { if (!isEdit || confirm('Ganti kriteria dengan rekomendasi kategori ini?')) recommend(); });
  newCat.addEventListener('input', function () { if (newCat.value && !isEdit && !rows.children.length) render(rubrics['default']); });
  document.getElementById('crit-add').addEventListener('click', function () { add('', ''); sum(); });
  document.getElementById('crit-rec').addEventListener('click', recommend);
  if (init.length) render(init); else recommend();
})();
