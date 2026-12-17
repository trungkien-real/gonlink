(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var csrf = (document.querySelector('meta[name=csrf]') || {}).content || '';

  /* ---------- Sao chép ---------- */
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(text);
    return new Promise(function (res, rej) {
      var t = document.createElement('textarea');
      t.value = text; t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select();
      try { document.execCommand('copy') ? res() : rej(); } catch (e) { rej(e); }
      document.body.removeChild(t);
    });
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-copy]');
    if (!b) return;
    e.preventDefault();
    var label = b.querySelector('.lbl');
    copyText(b.getAttribute('data-copy')).then(function () {
      if (label) { var old = label.textContent; label.textContent = 'Đã sao chép'; setTimeout(function () { label.textContent = old; }, 1500); }
      else { b.classList.add('copied'); b.title = 'Đã sao chép'; setTimeout(function () { b.classList.remove('copied'); }, 1500); }
    });
  });

  /* ---------- Xác nhận xóa ---------- */
  document.addEventListener('submit', function (e) {
    var m = e.target.getAttribute('data-confirm');
    if (m && !window.confirm(m)) e.preventDefault();
  });

  /* ---------- Menu mobile ---------- */
  var burger = $('.burger');
  if (burger) burger.addEventListener('click', function () { $('.nav').classList.toggle('open'); });
  document.addEventListener('click', function (e) {
    $$('.dd[open]').forEach(function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); });
  });

  /* ---------- QR ---------- */
  function qrModel(text, level) {
    var qr = qrcode(0, level || 'M');
    qr.addData(text);
    qr.make();
    return qr;
  }
  function drawQR(canvas, text, o) {
    o = Object.assign({ size: 512, fg: '#000000', bg: '#ffffff', margin: 2, level: 'M' }, o || {});
    var qr = qrModel(text, o.level), n = qr.getModuleCount(), total = n + o.margin * 2;
    var cell = Math.max(1, Math.floor(o.size / total)), px = cell * total;
    canvas.width = canvas.height = px;
    var ctx = canvas.getContext('2d');
    ctx.fillStyle = o.bg; ctx.fillRect(0, 0, px, px);
    ctx.fillStyle = o.fg;
    for (var r = 0; r < n; r++) for (var c = 0; c < n; c++)
      if (qr.isDark(r, c)) ctx.fillRect((c + o.margin) * cell, (r + o.margin) * cell, cell, cell);
  }
  function qrSVG(text, o) {
    o = Object.assign({ fg: '#000000', bg: '#ffffff', margin: 2, level: 'M' }, o || {});
    var qr = qrModel(text, o.level), n = qr.getModuleCount(), t = n + o.margin * 2, d = '';
    for (var r = 0; r < n; r++) for (var c = 0; c < n; c++)
      if (qr.isDark(r, c)) d += 'M' + (c + o.margin) + ' ' + (r + o.margin) + 'h1v1h-1z';
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + t + ' ' + t + '" shape-rendering="crispEdges"><rect width="100%" height="100%" fill="' + o.bg + '"/><path d="' + d + '" fill="' + o.fg + '"/></svg>';
  }
  function download(name, href) {
    var a = document.createElement('a'); a.href = href; a.download = name;
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
  }
  window.GL = { drawQR: drawQR, qrSVG: qrSVG, download: download, copyText: copyText };

  var dlg = $('#qr-dialog');
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-qr]');
    if (!b || !dlg) return;
    e.preventDefault();
    var text = b.getAttribute('data-qr');
    try { drawQR($('canvas', dlg), text, { size: 640 }); } catch (err) { alert('Không tạo được QR cho nội dung này.'); return; }
    $('.u', dlg).textContent = text;
    dlg.setAttribute('data-text', text);
    dlg.showModal();
  });
  if (dlg) {
    $('[data-close]', dlg).addEventListener('click', function () { dlg.close(); });
    dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    $('[data-dl-png]', dlg).addEventListener('click', function () {
      download('qr-code.png', $('canvas', dlg).toDataURL('image/png'));
    });
    $('[data-dl-svg]', dlg).addEventListener('click', function () {
      var blob = new Blob([qrSVG(dlg.getAttribute('data-text'))], { type: 'image/svg+xml' });
      download('qr-code.svg', URL.createObjectURL(blob));
    });
  }

  /* ---------- Rút gọn ở trang chủ ---------- */
  var form = $('#shorten-form');
  var KEY = 'gl_recent';
  function loadRecent() { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; } }
  function saveRecent(l) {
    try {
      var list = loadRecent().filter(function (x) { return x.code !== l.code; });
      list.unshift({ code: l.code, short_url: l.short_url, url: l.url });
      localStorage.setItem(KEY, JSON.stringify(list.slice(0, 6)));
    } catch (e) {}
  }
  function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
  function renderRecent() {
    var box = $('#recent'); if (!box) return;
    var list = loadRecent();
    if (!list.length) { box.hidden = true; return; }
    box.hidden = false;
    $('#recent-list').innerHTML = list.map(function (l) {
      return '<div class="recent-item"><div class="u"><b><a href="' + esc(l.short_url) + '" target="_blank" rel="noopener">' + esc(l.short_url) + '</a></b><span>' + esc(l.url) + '</span></div>' +
        '<button type="button" class="btn-icon" title="Sao chép" data-copy="' + esc(l.short_url) + '">' + (window.GL_ICON_COPY || 'Chép') + '</button>' +
        '<button type="button" class="btn-icon" title="QR Code" data-qr="' + esc(l.short_url) + '">' + (window.GL_ICON_QR || 'QR') + '</button></div>';
    }).join('');
  }
  if (form) {
    renderRecent();
    var clearBtn = $('#recent-clear');
    if (clearBtn) clearBtn.addEventListener('click', function () { localStorage.removeItem(KEY); renderRecent(); });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = $('button[type=submit]', form), err = $('#shorten-error'), res = $('#result');
      err.hidden = true; btn.disabled = true;
      var old = btn.textContent; btn.textContent = 'Đang xử lý…';
      fetch(form.action, {
        method: 'POST',
        headers: { 'X-CSRF-Token': csrf, 'Accept': 'application/json' },
        body: new FormData(form)
      }).then(function (r) { return r.json().catch(function () { return { ok: false, error: 'Phản hồi không hợp lệ từ máy chủ.' }; }); })
        .then(function (d) {
          if (!d.ok) { err.textContent = d.error || 'Có lỗi xảy ra.'; err.hidden = false; res.hidden = true; return; }
          var l = d.link;
          var a = $('#res-short'); a.textContent = l.short_url; a.href = l.short_url;
          $('#res-orig').textContent = l.url;
          $('#res-copy').setAttribute('data-copy', l.short_url);
          $('#res-qr').setAttribute('data-qr', l.short_url);
          $('#res-preview').href = l.short_url + '+';
          var st = $('#res-stats');
          if (st) { if (d.stats_url) { st.href = d.stats_url; st.hidden = false; } else { st.hidden = true; } }
          var hint = $('#res-hint'); if (hint) hint.hidden = !!d.stats_url;
          res.hidden = false;
          saveRecent(l); renderRecent();
          copyText(l.short_url).catch(function () {});
        })
        .catch(function () { err.textContent = 'Không kết nối được máy chủ. Vui lòng thử lại.'; err.hidden = false; })
        .then(function () { btn.disabled = false; btn.textContent = old; });
    });
  }

  /* ---------- Trang QR ---------- */
  var qrForm = $('#qr-tool');
  if (qrForm) {
    var cv = $('#qr-canvas'), msg = $('#qr-msg');
    var val = function (n) { return qrForm.elements[n].value; };
    var current = '';
    var render = function () {
      var text = val('text').trim();
      msg.textContent = '';
      if (!text) { cv.getContext('2d').clearRect(0, 0, cv.width, cv.height); cv.width = cv.height = 10; return; }
      try {
        drawQR(cv, text, { size: parseInt(val('size'), 10) || 512, fg: val('fg'), bg: val('bg'), margin: parseInt(val('margin'), 10), level: val('level') });
        current = text;
      } catch (e) { msg.textContent = 'Nội dung quá dài để tạo QR. Hãy rút gọn link trước.'; }
    };
    ['input', 'change'].forEach(function (ev) { qrForm.addEventListener(ev, render); });
    $('#qr-png').addEventListener('click', function () { download('qr-code.png', cv.toDataURL('image/png')); });
    $('#qr-svg').addEventListener('click', function () {
      if (!current) return;
      var o = { fg: val('fg'), bg: val('bg'), margin: parseInt(val('margin'), 10), level: val('level') };
      download('qr-code.svg', URL.createObjectURL(new Blob([qrSVG(current, o)], { type: 'image/svg+xml' })));
    });
    var dyn = $('#qr-dynamic');
    if (dyn) dyn.addEventListener('click', function () {
      var text = val('text').trim();
      if (!/^https?:\/\//i.test(text) && text.indexOf('.') < 0) { msg.textContent = 'QR động cần một đường link (http/https).'; return; }
      dyn.disabled = true;
      var fd = new FormData(); fd.append('url', text); fd.append('title', 'QR động');
      fetch('/shorten', { method: 'POST', headers: { 'X-CSRF-Token': csrf, 'Accept': 'application/json' }, body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (!d.ok) { msg.textContent = d.error; return; }
          qrForm.elements.text.value = d.link.short_url;
          render();
          msg.textContent = 'Đã tạo QR động: ' + d.link.short_url + (d.stats_url ? ' — xem thống kê trong trang quản lý.' : '');
        })
        .catch(function () { msg.textContent = 'Không kết nối được máy chủ.'; })
        .then(function () { dyn.disabled = false; });
    });
    render();
  }

  /* ---------- Bio editor ---------- */
  var rows = $('#bio-rows');
  if (rows) {
    var tpl = $('#bio-row-tpl');
    var add = function () { rows.appendChild(tpl.content.cloneNode(true)); };
    $('#bio-add').addEventListener('click', function () { if (rows.children.length < 20) add(); });
    rows.addEventListener('click', function (e) {
      var row = e.target.closest('.bio-row'); if (!row) return;
      if (e.target.closest('[data-rm]')) row.remove();
      if (e.target.closest('[data-up]') && row.previousElementSibling) rows.insertBefore(row, row.previousElementSibling);
      if (e.target.closest('[data-down]') && row.nextElementSibling) rows.insertBefore(row.nextElementSibling, row);
    });
    if (!rows.children.length) add();
  }
})();
