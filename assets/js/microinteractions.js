(function () {
  'use strict';

  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const targets = Array.from(document.querySelectorAll('[data-magnetic]'));
  const cleanups = [];

  if (!targets.length || !finePointer.matches || reducedMotion.matches) return;

  targets.forEach(function (target) {
    let frame = 0;
    let pointerX = 0;
    let pointerY = 0;
    let rect = null;

    function paint() {
      frame = 0;
      if (!rect) return;
      const centerX = rect.left + rect.width / 2;
      const centerY = rect.top + rect.height / 2;
      const maxOffset = Math.min(7, rect.width * .035);
      const offsetX = Math.max(-maxOffset, Math.min(maxOffset, (pointerX - centerX) * .12));
      const offsetY = Math.max(-maxOffset, Math.min(maxOffset, (pointerY - centerY) * .16));
      target.style.setProperty('--magnet-x', offsetX.toFixed(2) + 'px');
      target.style.setProperty('--magnet-y', offsetY.toFixed(2) + 'px');
    }

    function onPointerEnter(event) {
      rect = target.getBoundingClientRect();
      pointerX = event.clientX;
      pointerY = event.clientY;
      target.classList.remove('is-magnetic-reset');
      target.classList.add('is-magnetic');
      if (!frame) frame = requestAnimationFrame(paint);
    }

    function onPointerMove(event) {
      pointerX = event.clientX;
      pointerY = event.clientY;
      if (!frame) frame = requestAnimationFrame(paint);
    }

    function reset() {
      if (frame) cancelAnimationFrame(frame);
      frame = 0;
      rect = null;
      target.classList.remove('is-magnetic');
      target.classList.add('is-magnetic-reset');
      target.style.setProperty('--magnet-x', '0px');
      target.style.setProperty('--magnet-y', '0px');
    }

    target.addEventListener('pointerenter', onPointerEnter, { passive: true });
    target.addEventListener('pointermove', onPointerMove, { passive: true });
    target.addEventListener('pointerleave', reset, { passive: true });
    target.addEventListener('blur', reset);

    cleanups.push(function () {
      if (frame) cancelAnimationFrame(frame);
      target.removeEventListener('pointerenter', onPointerEnter);
      target.removeEventListener('pointermove', onPointerMove);
      target.removeEventListener('pointerleave', reset);
      target.removeEventListener('blur', reset);
    });
  });

  window.addEventListener('pagehide', function () {
    cleanups.forEach(function (cleanup) { cleanup(); });
  }, { once: true });
})();
