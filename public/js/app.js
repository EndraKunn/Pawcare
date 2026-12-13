/* PawCare - JS ringan tanpa dependensi */
(function () {
  // Konfirmasi sebelum aksi berbahaya: <form data-confirm="Pesan?">
  document.addEventListener('submit', function (e) {
    var msg = e.target.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) e.preventDefault();
  });


  // Pratinjau foto yang dipilih: <input type="file" data-preview="idGambar">
  document.addEventListener('change', function (e) {
    var input = e.target;
    if (!input || input.type !== 'file' || !input.dataset.preview) return;
    var img = document.getElementById(input.dataset.preview);
    var file = input.files && input.files[0];
    if (img && file && file.type.indexOf('image/') === 0) {
      img.onerror = null;
      img.src = URL.createObjectURL(file);
    }
  });

  // Pratinjau total booking (HANYA tampilan; server menghitung ulang total sebenarnya).
  var box = document.getElementById('bk');
  if (box) {
    var rp = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };
    var rows = box.querySelectorAll('.svc');
    var list = document.getElementById('sumList');
    var totalEl = document.getElementById('sumTotal');
    var update = function () {
      var html = '', total = 0;
      rows.forEach(function (row) {
        var cb = row.querySelector('input[type=checkbox]');
        var q = row.querySelector('input[type=number]');
        row.classList.toggle('on', cb.checked);
        if (cb.checked) {
          var qty = Math.max(1, parseInt(q.value || '1', 10));
          var price = parseFloat(row.dataset.price);
          total += price * qty;
          html += '<div class="sum-row"><span></span><b>' + rp(price * qty) + '</b></div>';
          var span = document.createElement('span');
          span.textContent = row.dataset.name + ' × ' + qty;
          html = html.replace('<span></span>', span.outerHTML);
        }
      });
      list.innerHTML = html || '<p class="sm mut">Belum ada layanan dipilih.</p>';
      totalEl.textContent = rp(total);
    };
    box.addEventListener('input', update);
    box.addEventListener('change', update);
    update();
  }
  // Tombol mata pada input sandi: <button data-pw-toggle> di dalam .pw-wrap.
  document.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('[data-pw-toggle]') : null;
    if (!btn) return;
    var wrap = btn.closest('.pw-wrap');
    var input = wrap ? wrap.querySelector('input') : null;
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-label', show ? 'Sembunyikan sandi' : 'Tampilkan sandi');
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    var eye = btn.querySelector('[data-eye]');
    var eyeOff = btn.querySelector('[data-eye-off]');
    if (eye && eyeOff) { eye.hidden = show; eyeOff.hidden = !show; }
    input.focus();
  });

  // Isi dropdown jam 24 jam dari tombol slot cepat.
  window.setPawcareTime = function (name, val) {
    var field = document.querySelector('[name="' + name + '"]');
    if (!field) return;
    field.value = val;
    field.dispatchEvent(new Event('change', { bubbles: true }));
  };
})();

/* PawCare Password Eye & 24h Time Helper */
(function () {
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-pw-toggle]');
    if (!btn) return;
    var wrap = btn.closest('.pw-wrap');
    var input = wrap ? wrap.querySelector('input') : null;
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    var openIc = btn.querySelector('.pw-eye-open');
    var closedIc = btn.querySelector('.pw-eye-closed');
    if (openIc) openIc.style.display = show ? 'none' : '';
    if (closedIc) closedIc.style.display = show ? '' : 'none';
    btn.setAttribute('aria-label', show ? 'Sembunyikan sandi' : 'Tampilkan sandi');
  });

  window.setPawcareTime = function (name, val) {
    var el = document.querySelector('[name="' + name + '"]');
    if (!el) return;
    if (el.tagName === 'SELECT') {
      var found = Array.prototype.some.call(el.options, function (opt) { return opt.value === val; });
      if (!found && val) {
        var opt = document.createElement('option');
        opt.value = val;
        opt.textContent = val;
        el.appendChild(opt);
      }
    }
    el.value = val;
    el.dispatchEvent(new Event('change', { bubbles: true }));
  };
})();
