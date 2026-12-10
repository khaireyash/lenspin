(function () {
  'use strict';

  function initCompare(el) {
    if (el.dataset.lpCompareInit) return;
    el.dataset.lpCompareInit = '1';

    const vertical = el.dataset.orientation === 'vertical';
    const startPos = parseFloat(el.dataset.start) || 50;
    const divider = el.querySelector('.lp-divider');
    const badgeBefore = el.querySelector('.lp-badge-before');
    const badgeAfter = el.querySelector('.lp-badge-after');
    let activePointer = null;

    function updateBadges(pct) {
      if (badgeBefore) badgeBefore.classList.toggle('is-hidden', pct < 16);
      if (badgeAfter) badgeAfter.classList.toggle('is-hidden', pct > 84);
    }

    function setPos(pct) {
      const clamped = Math.max(0, Math.min(100, pct));
      el.style.setProperty('--lp-pos', clamped.toFixed(2) + '%');
      if (divider) divider.setAttribute('aria-valuenow', Math.round(clamped));
      updateBadges(clamped);
    }

    function updateFromClient(clientX, clientY) {
      const clip = el.querySelector('.lp-media-clip') || el;
      const rect = clip.getBoundingClientRect();
      const pct = vertical
        ? ((clientY - rect.top) / rect.height) * 100
        : ((clientX - rect.left) / rect.width) * 100;
      setPos(pct);
    }

    el.addEventListener('pointerdown', function (e) {
      if (e.target.closest('.lp-fs-btn')) return;
      activePointer = e.pointerId;
      el.classList.remove('is-resetting');
      el.classList.add('is-dragging');
      if (el.setPointerCapture) {
        try { el.setPointerCapture(e.pointerId); } catch (err) {}
      }
      updateFromClient(e.clientX, e.clientY);
    });

    el.addEventListener('pointermove', function (e) {
      if (activePointer !== e.pointerId) return;
      updateFromClient(e.clientX, e.clientY);
    });

    function endDrag(e) {
      if (activePointer !== e.pointerId) return;
      activePointer = null;
      el.classList.remove('is-dragging');
    }

    el.addEventListener('pointerup', endDrag);
    el.addEventListener('pointercancel', endDrag);

    el.addEventListener('dblclick', function (e) {
      if (e.target.closest('.lp-fs-btn')) return;
      el.classList.add('is-resetting');
      setPos(startPos);
      setTimeout(function () { el.classList.remove('is-resetting'); }, 480);
    });

    if (divider) {
      divider.addEventListener('keydown', function (e) {
        const cur = parseFloat(el.style.getPropertyValue('--lp-pos')) || 50;
        const step = e.shiftKey ? 10 : 2;
        if ((!vertical && e.key === 'ArrowLeft') || (vertical && e.key === 'ArrowUp')) {
          e.preventDefault();
          setPos(cur - step);
        } else if ((!vertical && e.key === 'ArrowRight') || (vertical && e.key === 'ArrowDown')) {
          e.preventDefault();
          setPos(cur + step);
        }
      });
    }

    updateBadges(startPos);
  }

  function initHotspots(container) {
    if (container.dataset.lpHotspotInit) return;
    container.dataset.lpHotspotInit = '1';

    const wraps = container.querySelectorAll('.lp-pin-wrap');
    const mobileCard = container.querySelector('[data-lp-mobile-card]');

    function closeAll(except) {
      wraps.forEach(function (w) {
        if (w === except) return;
        w.classList.remove('is-open');
        const btn = w.querySelector('.lp-pin-dot');
        const pop = w.querySelector('.lp-popover');
        if (btn) btn.setAttribute('aria-expanded', 'false');
        if (pop) pop.hidden = true;
      });
      if (!except && mobileCard) {
        mobileCard.hidden = true;
        mobileCard.textContent = '';
      }
    }

    wraps.forEach(function (wrap) {
      const btn = wrap.querySelector('.lp-pin-dot');
      const pop = wrap.querySelector('.lp-popover');
      if (!btn || !pop) return;

      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = wrap.classList.contains('is-open');
        closeAll(wrap);
        wrap.classList.toggle('is-open', !isOpen);
        btn.setAttribute('aria-expanded', String(!isOpen));
        pop.hidden = isOpen;

        if (mobileCard) {
          if (isOpen) {
            mobileCard.hidden = true;
            mobileCard.textContent = '';
          } else {
            mobileCard.textContent = '';
            const body = pop.querySelector('.lp-pop-body');
            if (body) {
              mobileCard.appendChild(body.cloneNode(true));
              mobileCard.hidden = false;
            }
          }
        }
      });
    });

    document.addEventListener('click', function (e) {
      if (!container.contains(e.target)) closeAll(null);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeAll(null);
    });
  }

  function initFullscreen(btn) {
    if (btn.dataset.lpFsInit) return;
    btn.dataset.lpFsInit = '1';

    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      const stage = btn.closest('.lp-compare, .lp-hotspot');
      if (!stage) return;

      if (document.fullscreenElement === stage) {
        document.exitFullscreen().catch(function () {});
      } else if (stage.requestFullscreen) {
        stage.requestFullscreen().catch(function () {});
      }
    });
  }

  function boot() {
    document.querySelectorAll('[data-lp-compare]').forEach(initCompare);
    document.querySelectorAll('[data-lp-hotspot]').forEach(initHotspots);
    document.querySelectorAll('[data-lp-fs]').forEach(initFullscreen);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
