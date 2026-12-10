(function () {
  'use strict';

  const app = document.getElementById('lp-admin-app');
  const $ = (id) => document.getElementById(id);

  // Modern Clipboard Copy for Shortcode
  const copyBtn = $('lp-copy-shortcode');
  const codeInp = $('lp-shortcode-input');
  if (copyBtn && codeInp) {
    copyBtn.addEventListener('click', function () {
      const val = codeInp.value;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(val).then(function () {
          copyBtn.textContent = 'Copied!';
          setTimeout(function () { copyBtn.textContent = 'Copy'; }, 1600);
        });
      } else {
        codeInp.select();
      }
    });
  }

  if (!app) return;

  function setPreviewImage(container, url) {
    container.textContent = '';
    if (url) {
      const img = document.createElement('img');
      img.src = url;
      img.alt = '';
      container.appendChild(img);
    } else {
      const span = document.createElement('span');
      span.textContent = 'No image selected';
      container.appendChild(span);
    }
  }

  function setStageImage(url) {
    if (!url) return;
    const empty = $('lp-empty-stage');
    if (empty) empty.remove();
    let img = $('lp-hotspot-img');
    if (!img) {
      img = document.createElement('img');
      img.id = 'lp-hotspot-img';
      img.alt = '';
      $('lp-pin-stage').prepend(img);
    }
    img.src = url;
  }

  // Mode Switcher
  app.querySelectorAll('input[name="lenspin_mode"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
      app.querySelectorAll('.lp-mode-tab').forEach(function (t) { t.classList.remove('active'); });
      radio.closest('.lp-mode-tab').classList.add('active');
      const isHotspot = radio.value === 'hotspot';
      $('lp-panel-compare').classList.toggle('active', !isHotspot);
      $('lp-panel-hotspot').classList.toggle('active', isHotspot);
    });
  });

  const posRange = $('lp-start-pos');
  if (posRange) {
    posRange.addEventListener('input', function () { $('lp-pos-val').textContent = posRange.value; });
  }

  // Visual Pin Dropper + Drag-to-Move State
  let pins = [];
  let activeIdx = -1;
  let draggingIdx = -1;
  let didDrag = false;

  try {
    pins = JSON.parse($('lp-pins-input').value || '[]');
    if (!Array.isArray(pins)) pins = [];
  } catch (e) { pins = []; }

  function syncPinsInput() {
    $('lp-pins-input').value = JSON.stringify(pins);
  }

  function updateCoordsUI(idx) {
    if (idx === activeIdx && pins[idx]) {
      $('lp-pin-xy').textContent = pins[idx].x + '%, ' + pins[idx].y + '%';
    }
    const listItem = $('lp-pin-list').children[idx];
    if (listItem && pins[idx]) {
      const small = listItem.querySelector('small');
      if (small) small.textContent = pins[idx].x + '%, ' + pins[idx].y + '%';
    }
  }

  function renderPins() {
    const layer = $('lp-pin-layer');
    const list = $('lp-pin-list');
    layer.textContent = '';
    list.textContent = '';
    $('lp-pin-count').textContent = String(pins.length);

    pins.forEach(function (pin, idx) {
      // Draggable Admin Pin Dot
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'lp-admin-pin' + (idx === activeIdx ? ' active' : '');
      dot.style.left = pin.x + '%';
      dot.style.top = pin.y + '%';
      dot.textContent = String(idx + 1);

      dot.addEventListener('pointerdown', function (e) {
        e.stopPropagation();
        draggingIdx = idx;
        didDrag = false;
        selectPin(idx, false);
        if (dot.setPointerCapture) {
          try { dot.setPointerCapture(e.pointerId); } catch (err) {}
        }
      });

      dot.addEventListener('pointermove', function (e) {
        if (draggingIdx !== idx) return;
        const img = $('lp-hotspot-img');
        if (!img) return;
        didDrag = true;
        const rect = img.getBoundingClientRect();
        const x = Math.round(((e.clientX - rect.left) / rect.width) * 10000) / 100;
        const y = Math.round(((e.clientY - rect.top) / rect.height) * 10000) / 100;
        pins[idx].x = Math.max(0, Math.min(100, x));
        pins[idx].y = Math.max(0, Math.min(100, y));
        dot.style.left = pins[idx].x + '%';
        dot.style.top = pins[idx].y + '%';
        updateCoordsUI(idx);
        syncPinsInput();
      });

      dot.addEventListener('pointerup', function (e) {
        e.stopPropagation();
        if (draggingIdx === idx) {
          draggingIdx = -1;
          syncPinsInput();
        }
      });

      dot.addEventListener('click', function (e) {
        e.stopPropagation();
      });

      layer.appendChild(dot);

      // Safe DOM Pin List Item (No innerHTML)
      const item = document.createElement('div');
      item.className = 'lp-pin-list-item' + (idx === activeIdx ? ' active' : '');
      const titleSpan = document.createElement('span');
      titleSpan.textContent = '#' + (idx + 1) + ' · ' + (pin.title || 'Untitled Pin');
      const coordsSmall = document.createElement('small');
      coordsSmall.textContent = pin.x + '%, ' + pin.y + '%';
      item.appendChild(titleSpan);
      item.appendChild(coordsSmall);
      item.addEventListener('click', function () { selectPin(idx, true); });
      list.appendChild(item);
    });

    const editor = $('lp-pin-editor');
    const empty = $('lp-pin-editor-empty');
    if (activeIdx >= 0 && pins[activeIdx]) {
      const p = pins[activeIdx];
      empty.classList.add('lp-hidden');
      editor.classList.remove('lp-hidden');
      $('lp-pin-xy').textContent = p.x + '%, ' + p.y + '%';
      $('lp-pin-title').value = p.title || '';
      $('lp-pin-desc').value = p.desc || '';
      $('lp-pin-url').value = p.url || '';
      $('lp-pin-btn').value = p.btn || '';
    } else {
      empty.classList.remove('lp-hidden');
      editor.classList.add('lp-hidden');
    }

    syncPinsInput();
  }

  function selectPin(idx, rerender) {
    activeIdx = idx;
    if (rerender) {
      renderPins();
    } else {
      const dots = $('lp-pin-layer').children;
      const items = $('lp-pin-list').children;
      for (let i = 0; i < dots.length; i++) {
        dots[i].classList.toggle('active', i === idx);
        if (items[i]) items[i].classList.toggle('active', i === idx);
      }
      const p = pins[idx];
      if (p) {
        $('lp-pin-editor-empty').classList.add('lp-hidden');
        $('lp-pin-editor').classList.remove('lp-hidden');
        $('lp-pin-xy').textContent = p.x + '%, ' + p.y + '%';
        $('lp-pin-title').value = p.title || '';
        $('lp-pin-desc').value = p.desc || '';
        $('lp-pin-url').value = p.url || '';
        $('lp-pin-btn').value = p.btn || '';
      }
    }
  }

  // WP Media Picker
  function openMedia(target) {
    const frame = wp.media({
      title: 'Select Image',
      button: { text: 'Use this image' },
      multiple: false
    });

    frame.on('select', function () {
      const att = frame.state().get('selection').first().toJSON();
      const url = (att.sizes && att.sizes.large) ? att.sizes.large.url : att.url;

      if (target === 'before' || target === 'after') {
        $('lp-' + target + '-id').value = att.id;
        setPreviewImage($('lp-' + target + '-preview'), url);
      } else if (target === 'hotspot') {
        $('lp-hotspot-id').value = att.id;
        setStageImage(url);
      }
    });

    frame.open();
  }

  app.querySelectorAll('.lp-pick-img').forEach(function (btn) {
    btn.addEventListener('click', function () { openMedia(btn.dataset.target); });
  });

  app.querySelectorAll('.lp-clear-img').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const t = btn.dataset.target;
      $('lp-' + t + '-id').value = '';
      setPreviewImage($('lp-' + t + '-preview'), '');
    });
  });

  $('lp-pin-stage').addEventListener('click', function (e) {
    if (didDrag) {
      didDrag = false;
      return;
    }
    const img = $('lp-hotspot-img');
    if (!img) return;

    const rect = img.getBoundingClientRect();
    const x = Math.round(((e.clientX - rect.left) / rect.width) * 10000) / 100;
    const y = Math.round(((e.clientY - rect.top) / rect.height) * 10000) / 100;

    pins.push({
      x: Math.max(0, Math.min(100, x)),
      y: Math.max(0, Math.min(100, y)),
      title: 'Feature ' + (pins.length + 1),
      desc: '',
      url: '',
      btn: 'Learn more'
    });
    activeIdx = pins.length - 1;
    renderPins();
  });

  ['title', 'desc', 'url', 'btn'].forEach(function (field) {
    const el = $('lp-pin-' + field);
    if (!el) return;
    el.addEventListener('input', function (e) {
      if (activeIdx < 0 || !pins[activeIdx]) return;
      pins[activeIdx][field] = e.target.value;
      syncPinsInput();
      if (field === 'title') {
        const items = $('lp-pin-list').children;
        if (items[activeIdx]) {
          items[activeIdx].querySelector('span').textContent = '#' + (activeIdx + 1) + ' · ' + (e.target.value || 'Untitled Pin');
        }
      }
    });
  });

  $('lp-delete-pin').addEventListener('click', function () {
    if (activeIdx < 0) return;
    pins.splice(activeIdx, 1);
    activeIdx = pins.length ? Math.min(activeIdx, pins.length - 1) : -1;
    renderPins();
  });

  renderPins();
})();
